<p align="center">
  <a href="https://psalm.dev"><img src="https://raw.githubusercontent.com/psalm/psalm.dev/master/assets/images/logo.svg" alt="Psalm" height="64"></a>
</p>

<h1 align="center">weirdan/psalm-plugin-skeleton</h1>

<p align="center">
  <a href="https://packagist.org/packages/weirdan/psalm-plugin-skeleton"><img src="https://img.shields.io/packagist/dt/weirdan/psalm-plugin-skeleton.svg" alt="Packagist downloads"></a>
  <a href="https://github.com/psalm/psalm-plugin-skeleton/actions/workflows/ci.yml"><img src="https://github.com/psalm/psalm-plugin-skeleton/actions/workflows/ci.yml/badge.svg" alt="CI"></a>
</p>

<!-- template -->
A template for [Psalm](https://psalm.dev) plugins: a stub, a hook, a test for each, and CI. The text below this section is the README of your plugin.

## Start your plugin

1. Click **Use this template** on GitHub and clone your repository, or run:

    ```shell
    composer create-project weirdan/psalm-plugin-skeleton:dev-master psalm-plugin-clock
    ```

2. In the new directory, run this with your own package, repository on GitHub and namespace on the right side of the lines. In the command, a namespace with three parts is written `Acme\1Clock\1PsalmPlugin`. The command also removes this section, and turns on `.gitattributes`, which keeps the tests and other development files out of the package:

    ```shell
    for file in composer.json psalm.xml.dist README.md src/Plugin.php src/Hooks/CurrentDateHandler.php tests/psalm/default/psalm.xml; do
      sed -i.before-rename -E \
        -e '/^<!-- template -->/,/^<!-- end of template -->/d' \
        -e 's~weirdan/psalm-plugin-skeleton~acme/psalm-plugin-clock~g' \
        -e 's~psalm/psalm-plugin-skeleton~acme/psalm-plugin-clock~g' \
        -e 's~Weirdan(\\+)PsalmPluginSkeleton~Acme\1ClockPlugin~g' \
        "$file" && rm "$file.before-rename"
    done
    sed -i.before-rename -E -e '/^# Commented out/d' -e 's~^# /~/~' .gitattributes && rm .gitattributes.before-rename
    ```

    Then edit the author, email and description in `composer.json` by hand. In `LICENSE`, add your own copyright line and keep the existing one.

3. Check that everything works:

    ```shell
    composer update
    composer check
    ```

4. Write your first [stub](CONTRIBUTING.md#add-a-stub), [hook](CONTRIBUTING.md#add-a-hook) and [test](CONTRIBUTING.md#add-a-test). Then delete the example: `stubs/time.phpstub`, `src/Hooks/CurrentDateHandler.php` with its line in `src/Plugin.php`, both files in `tests/psalm/default/fixtures/`, and the example in this file.

5. [Submit the package to Packagist](https://packagist.org/packages/submit) and write your first release by hand. After that, each merge updates a draft of the next one.

When the plugin has users, compare what it reports on real projects before and after each pull request: [psalm/ecosystem-diff](https://github.com/psalm/ecosystem-diff).

<!-- end of template -->
This plugin tells [Psalm](https://psalm.dev) to report code that reads the system clock. Such code gives another result on every run, so it is hard to test.

```php
$order->paidAt = time();         // DeprecatedFunction
echo date('Y-m-d');              // DeprecatedFunction
echo date('Y-m-d', $timestamp);  // no issue
```

Psalm reports `DeprecatedFunction` as an error at `errorLevel` 1 and 2.

## Installation

With a `psalm.xml` already in place, run:

```shell
composer require --dev weirdan/psalm-plugin-skeleton
vendor/bin/psalm-plugin enable weirdan/psalm-plugin-skeleton
```

It needs Psalm 7.54 and PHP 8.2 or newer.

To contribute, start with [CONTRIBUTING.md](CONTRIBUTING.md).
