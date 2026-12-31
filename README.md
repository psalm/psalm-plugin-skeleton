# Psalm plugin skeleton

A template for [Psalm](https://psalm.dev) plugins: stubs, a hook, a test for each, and CI. This page is the guide for authors. It stays here, your plugin gets a short README of its own.

## Do you need a plugin?

Take the first line that fits:

| You want to | Use |
|---|---|
| describe the types of your own library | [annotations in its docblocks](https://psalm.dev/docs/annotating_code/library_authors/), Psalm also reads them in `vendor/` |
| correct a type of a library in one project | a stub file in [`<stubs>`](https://psalm.dev/docs/running_psalm/configuration/#stubs) of `psalm.xml` |
| check rules in one application | a plugin class [in the application](#rules-for-one-application), without a package |
| share stubs, or do what a docblock cannot | a plugin, go on |

## Start

You need Composer, PHP 8.2 or newer, and Linux, macOS or WSL (the tests do not run on Windows itself).

```shell
composer create-project psalm/plugin-skeleton:dev-master psalm-plugin-foo
cd psalm-plugin-foo
composer update
composer check
```

The first command asks for the name of your package and for its namespace. The last one ends with `OK: 3 passed. Exit code 0.`

Or click **Use this template** on GitHub and clone your repository. Then rename it before you change anything else:

```shell
php bin/init.php acme/psalm-plugin-foo 'Acme\Psalm\FooPlugin'
```

Now fill in what the script cannot know: `description` in `composer.json`, and the gaps in `README.md`. `license` in `composer.json` is your choice for your own code. The notice in `LICENSE` stays with the code that you took from the template.

## Read the example

It is about an invented library, `Acme\Library` in `tests/library/`:

```php
$container->make(Mailer::class);         // Mailer, from a stub
$container->get('mailer');               // Mailer, from a hook that reads an option in psalm.xml
$container->get('nope');                 // UnknownService, an issue of the plugin
$database->query("... '$_GET[name]'");   // TaintedSql, from a stub
```

Read the files in this order:

1. `tests/psalm/default/fixtures/Hook.php`: a test, which is also what users get.
2. `stubs/Container.phpstub` and `stubs/Database.phpstub`: a type, and a [taint sink](https://psalm.dev/docs/security_analysis/custom_taint_sinks/) in one line.
3. `src/Hooks/ContainerGetReturnTypeProvider.php`: what a stub cannot say.
4. `src/Plugin.php`: registers all of it.

## Make it yours

The steps use [pimple/pimple](https://github.com/silexphp/Pimple) as the library.

**1. Write a stub.** Install the library, and let Psalm write a first version:

```shell
composer require --dev pimple/pimple
vendor/bin/psalm --generate-stubs=generated.phpstub vendor/pimple/pimple/src
```

`generated.phpstub` has everything that Psalm read, not only this library. Copy the methods that you want to correct, then delete it. Here `stubs/Pimple.phpstub`:

```php
<?php

namespace Pimple;

class Container
{
    /** @return list<array-key> */
    public function keys() {}
}
```

The class keeps what the stub leaves out. A method that you declare can lose its `@param` and `@return` types, so copy those that are still right. And read the code of the library: PHP turns the id `'7'` into an int, so `list<string>` would be wrong here.

**2. Write a test.** Put a `?` where you want to see what Psalm says. Here `tests/psalm/default/fixtures/Keys.php`:

```php
<?php // Container::keys() returns the ids as a list

declare(strict_types=1);

namespace Keys;

use Pimple\Container;

use function Psalm\Testing\assertType;

assertType('?', (new Container())->keys());
(new Container())->keys('x'); // error: ?
```

`bless` fills it in. It writes what Psalm says today, so check that it is right:

```shell
vendor/bin/psalm-tester bless tests/psalm/default/fixtures/Keys.php
vendor/bin/psalm-tester run tests/psalm/default/fixtures/Keys.php
```

Now remove the stub for a moment and see the test fail. A test that passes without the feature tests nothing. An error without a comment fails too, so add a similar line that must not be reported. All about fixtures: [psalm/tester](https://github.com/psalm/psalm-tester#documentation).

**3. Write a hook, or none.** Most plugins are mostly stubs. If you need a hook, [pick the interface](#which-hook-for-what), replace `src/Hooks/ContainerGetReturnTypeProvider.php` and name the new class in `Plugin::HANDLERS`.

**4. Delete the example.**

```shell
rm -r tests/library
rm src/Hooks/ContainerGetReturnTypeProvider.php src/Issues/UnknownService.php
rm stubs/Container.phpstub stubs/Database.phpstub tests/psalm/default/fixtures/{Stub,Hook,Taint}.php
```

And by hand:

- `src/Plugin.php`: the line in `HANDLERS`, and the call of `configure()` with its comment
- `tests/psalm/default/psalm.xml`: the `<service>` line
- `composer.json`: `autoload-dev`, then run `composer dump-autoload`

This prints nothing when you are done, and `composer check` passes:

```shell
grep -rnE 'Acme.+Library|ContainerGet|UnknownService' . --exclude-dir=vendor --exclude-dir=.git
```

## Try it in a real project

In a project that has a `psalm.xml` (else run `vendor/bin/psalm --init` after the second line):

```shell
composer config repositories.foo path ../psalm-plugin-foo
composer require --dev 'acme/psalm-plugin-foo:@dev'
vendor/bin/psalm-plugin enable acme/psalm-plugin-foo
vendor/bin/psalm --no-cache
```

Composer links the directory, so each change of the plugin counts at once. Keep `--no-cache` while you change it: the cache can show the result of an earlier version of your code. `vendor/bin/psalm --no-cache --debug 2>&1 | grep 'Loaded plugin'` shows if Psalm loads it.

## Private, or part of something else

### A private plugin

Set `"license": "proprietary"`. An application finds the repository without Packagist after `composer config repositories.foo vcs git@git.example.org:acme/psalm-plugin-foo.git`. Not on GitHub? Delete `.github/`. Your CI needs two commands: `composer update` and `composer check`.

### Rules for one application

Put the plugin class into the application, where Composer can autoload it, and name it in `psalm.xml`: `<plugins><pluginClass class="App\Psalm\Plugin"/></plugins>`. Use hooks there and no stubs: Psalm prefers the code that it analyzes to a stub of it.

### A library that ships its plugin

Here the library is `acme/config`, with `"Acme\\Config\\": "src/"`, in the directory `../config`. Start a plugin with the namespace that it will have in the library, and [delete the example](#make-it-yours):

```shell
php bin/init.php acme/config-plugin 'Acme\Config\Psalm'
```

Then copy it into the library:

```shell
cd ../config
mkdir -p src/Psalm tests
cp ../psalm-plugin-foo/src/Plugin.php src/Psalm/
cp -R ../psalm-plugin-foo/stubs .
cp -R ../psalm-plugin-foo/tests/psalm tests/
```

In `src/Psalm/Plugin.php`, change `/../stubs/` to `/../../stubs/`. With a wrong path no stub is loaded, and Psalm says nothing. Add this to `composer.json`:

```json
"require-dev": { "psalm/tester": "^0.2", "vimeo/psalm": "^7.54" },
"conflict": { "psalm/psalm-plugin-api": "<0.5.9 || >=0.6" },
"extra": { "psalm": { "pluginClass": "Acme\\Config\\Psalm\\Plugin" } }
```

After `composer update`, write a stub and a fixture there, and run them with `vendor/bin/psalm-tester run`. `type` stays `library`, and users without Psalm do not have to install it. Users with Psalm run `psalm-plugin enable` once. Psalm 6 does not know `psalm/psalm-plugin-api`, so `conflict` does not stop it: name the Psalm that you support in the README of the library.

## Traps

Stubs:

- `addStubFile()` ignores a file that does not exist. A missing file in `<stubs>` of `psalm.xml` is an error.
- One docblock tag per line. In `/** @return int @deprecated */`, Psalm drops `@deprecated`.
- A function that is declared again loses the docblock of the earlier declaration, taint annotations included. Copy it. A method keeps its taint sinks, for parameters with the same name.
- [`@psalm-stub-override`](https://psalm.dev/docs/annotating_code/supported_annotations/#psalm-stub-override) finds stubs of classes that are gone. But Psalm crashes if it has not read the class before the stubs, also when the library is installed and the project does not use the class. Use it only if your plugin requires the library, and pass the class to `queueClassLikeForScanning()`.

Hooks:

- `registerHooksFromClass()` wants a class that is loaded. This is why `Plugin.php` calls `class_exists()`.
- In a provider, `null` means "I do not know". Any other answer replaces what Psalm knows.
- `UndefinedClass` for a class that exists: only your plugin names it. Pass it to `queueClassLikeForScanning()`.
- Write the class names of the library as strings, if the plugin has to load without it.
- Several processes analyze the files. A static property that you set in `Plugin::__invoke()` reaches all of them. What a hook collects during the analysis stays in its process.
- If the plugin reads a file of the project, name it in [`getFileReads()`](https://psalm.dev/docs/running_psalm/plugins/authoring_plugins/#declaring-the-files-your-plugin-reads). Else users see old results.
- `Psalm\Internal` changes without notice. `composer check` reports it, but not in a namespace that starts with `Psalm\`.

Tests:

- One suite has one config. For another value of an option, copy `tests/psalm/default/` to `tests/psalm/other/`.
- A fixture names all classes that it needs. If it passes only next to another fixture, something is missing.

## Which hook for what

| To | Implement |
|---|---|
| infer what a method or function returns | `MethodReturnTypeProviderInterface`, `FunctionReturnTypeProviderInterface` |
| change the parameters it accepts | `MethodParamsProviderInterface`, `FunctionParamsProviderInterface` |
| make a magic method or property exist | `MethodExistenceProviderInterface`, `PropertyExistenceProviderInterface` |
| report a call | `AfterMethodCallAnalysisInterface`, `AfterEveryFunctionCallAnalysisInterface` |
| report a class or an expression | `AfterClassLikeAnalysisInterface`, `AfterExpressionAnalysisInterface` |
| add or remove taints of a call | `AddCallTaintsInterface`, `RemoveCallTaintsInterface` |

All hooks: [Psalm API](https://psalm.dev/docs/running_psalm/plugins/authoring_plugins/#psalm-api). How to read and build types: [type system](https://psalm.dev/docs/running_psalm/plugins/plugins_type_system/). Plugins to read, from small to large: [mockery](https://github.com/psalm/psalm-plugin-mockery), [phpunit](https://github.com/psalm/psalm-plugin-phpunit), [symfony](https://github.com/psalm/psalm-plugin-symfony).

## Several versions of the library

`Plugin.php` loads `stubs/*.phpstub`. Put what fits only some versions into a directory, and add to `__invoke()`:

```php
if (InstalledVersions::isInstalled('acme/library')
    && InstalledVersions::satisfies(new VersionParser(), 'acme/library', '^2.0')
) {
    $registration->addStubFile(__DIR__ . '/../stubs/2.x/Container.phpstub');
}
```

The classes are `Composer\InstalledVersions` and `Composer\Semver\VersionParser`; add `composer/semver` to `require`. A fixture for these versions starts with:

```php
<?php // What only version 2 has

// psalm-tester: requires acme/library ^2.0
```

## Release

1. Push, and see CI pass. It tests the oldest PHP and Psalm that `composer.json` allows, and the newest.
2. `git archive HEAD | tar -t` shows what users get: `src/`, `stubs/`, `composer.json`, `LICENSE`, `README.md`.
3. Tag `0.1.0` and [submit the package to Packagist](https://packagist.org/packages/submit). `"type": "psalm-plugin"` puts it on the [list of plugins](https://packagist.org/?type=psalm-plugin).

## When Psalm changes

CI also runs every week, because a new Psalm can break a plugin that nobody touched. [psalm/psalm-plugin-api](https://github.com/psalm/psalm-plugin-api#changelog) is the version of the plugin API, and its README lists what breaks. `^0.5.9` ends before `0.6`: until you allow that, Composer installs an old Psalm without a word. `composer outdated --direct` shows it. Then allow both, `^0.5.9 || ^0.6`, and CI tests both. Raise the newest PHP in `.github/workflows/ci.yml` when Psalm supports a new one.

## Plugins of the organization `psalm`

Copy from [psalm-plugin-mockery](https://github.com/psalm/psalm-plugin-mockery): the [rules for titles](https://github.com/psalm/psalm-plugin-mockery/blob/master/CONTRIBUTING.md) and [their check](https://github.com/psalm/psalm-plugin-mockery/blob/master/.github/workflows/pr_title.yml), the release notes ([workflow](https://github.com/psalm/psalm-plugin-mockery/blob/master/.github/workflows/pr_release_drafter.yml), [config](https://github.com/psalm/psalm-plugin-mockery/blob/master/.github/config/release_drafter.yml)), and the merge of [Dependabot](https://github.com/psalm/psalm-plugin-mockery/blob/master/.github/workflows/dependabot_auto_merge.yml) updates. [psalm/ecosystem-diff](https://github.com/psalm/ecosystem-diff) compares what a pull request changes on real projects. If Psalm itself requires the plugin, set `COMPOSER_ROOT_VERSION` in CI, [as mockery does](https://github.com/psalm/psalm-plugin-mockery/blob/master/.github/workflows/ci.yml), or Composer cannot install the newest Psalm.
