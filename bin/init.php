<?php

/**
 * Makes the template yours, once: renames the package and the namespace, puts the README of the plugin in place,
 * turns on .gitattributes, and removes what is only for the template, this file included.
 * Plain PHP: it needs no `composer install`.
 *
 *     php bin/init.php acme/psalm-plugin-foo                        # namespace Acme\PsalmPluginFoo
 *     php bin/init.php acme/psalm-plugin-foo 'Acme\Psalm\FooPlugin'
 */

declare(strict_types=1);

const OLD_PACKAGE = 'weirdan/psalm-plugin-skeleton';
const OLD_NAMESPACE = 'Weirdan\PsalmPluginSkeleton';
const GUIDE_TITLE = '# Psalm plugin skeleton';
const USAGE = "Usage: php bin/init.php vendor/name ['Vendor\\Namespace']\n";

// Stop at the first file that cannot be written. Some are renamed by then, so start again with a fresh copy.
set_error_handler(static fn(int $level, string $message): never => throw new ErrorException($message, 0, $level));

function reject(string $what, string $input): never
{
    fwrite(STDERR, "$what: $input\nNothing was changed. " . USAGE);
    exit(1);
}

$root = dirname(__DIR__);
$composer = json_decode((string) file_get_contents("$root/composer.json"), flags: JSON_THROW_ON_ERROR);
$change = match (true) {
    ($composer->name ?? null) !== OLD_PACKAGE => 'composer.json has another name',
    !is_file("$root/README.plugin.md") => 'README.plugin.md is missing',
    !is_file("$root/README.md"),
    !str_starts_with((string) file_get_contents("$root/README.md"), GUIDE_TITLE) => 'README.md is not the guide',
    default => null,
};
if ($change !== null) {
    fwrite(STDERR, "This is no longer the untouched template: $change. Nothing was changed.\n"
        . "Run this script in a fresh copy and move your files there, or rename by hand and delete bin/init.php.\n");
    exit(1);
}

$package = $argv[1] ?? null;
$ask = $package === null && stream_isatty(STDIN);
if ($ask) {
    echo 'Package name, such as acme/psalm-plugin-foo (empty: later): ';
    $package = trim((string) fgets(STDIN)) ?: null;
}
if ($package === null) {
    echo "The template is not renamed yet.\n", USAGE;
    exit(0); // `composer create-project --no-interaction` ends here, and that is not an error
}
if (preg_match('~^[a-z0-9]([_.-]?[a-z0-9]+)*/[a-z0-9](([_.]|-{1,2})?[a-z0-9]+)*$~D', $package) !== 1) {
    reject('Not a package name in lower case, vendor/name', $package);
}

$default = str_replace(['-', '_', '.', '/'], ['', '', '', '\\'], ucwords($package, '-_./'));
$namespace = $argv[2] ?? $default;
if ($ask) {
    echo "Namespace (empty: $default): ";
    $namespace = trim((string) fgets(STDIN)) ?: $default;
}
if (preg_match('~^[a-z_][a-z0-9_]*(\\\\[a-z_][a-z0-9_]*)*$~Di', $namespace) !== 1) {
    reject('Not a namespace, Vendor\Namespace', $namespace);
}

$replacements = [
    OLD_PACKAGE => $package,
    OLD_NAMESPACE => $namespace,
    str_replace('\\', '\\\\', OLD_NAMESPACE) => str_replace('\\', '\\\\', $namespace), // as JSON writes it
];
$files = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
    static fn(SplFileInfo $file): bool => !in_array($file->getFilename(), ['vendor', '.git'], true),
));
foreach ($files as $path => $file) {
    if (!$file->isFile() || $file->isLink() || $path === __FILE__) {
        continue;
    }

    $old = (string) file_get_contents($path);
    $new = strtr($old, $replacements);
    if ($path === $root . DIRECTORY_SEPARATOR . 'composer.json') {
        $composer = json_decode($new, flags: JSON_THROW_ON_ERROR);
        unset($composer->scripts->{'post-create-project-cmd'});
        // Only what is still that of the template: you may have filled in your own already.
        if (($composer->description ?? null) === 'A template for Psalm plugins') {
            $composer->description = 'A Psalm plugin for ...';
        }
        $composer->authors = array_values(array_filter(
            $composer->authors ?? [],
            static fn(object $author): bool => ($author->email ?? null) !== 'weirdan@gmail.com',
        ));
        $composer->support = array_filter(
            (array) ($composer->support ?? []),
            static fn(string $url): bool => !str_contains($url, 'github.com/psalm/psalm-plugin-skeleton'),
        );
        foreach (['authors', 'support'] as $key) {
            if ($composer->$key === []) {
                unset($composer->$key);
            }
        }
        $new = json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
    }
    if ($path === $root . DIRECTORY_SEPARATOR . '.gitattributes') {
        $new = preg_replace(['~^# template: .*\n~m', '~^# (/.* export-ignore)$~m'], ['', '$1'], $new);
    }
    if ($new !== $old) {
        file_put_contents($path, $new);
    }
}

if (is_file("$root/.github/workflows/template.yml")) {
    unlink("$root/.github/workflows/template.yml");
}
rename("$root/README.plugin.md", "$root/README.md");
unlink(__FILE__);
if (scandir(__DIR__) === ['.', '..']) {
    rmdir(__DIR__);
}

echo "$package is ready, with the namespace $namespace.\nNext: composer update && composer check\n";
