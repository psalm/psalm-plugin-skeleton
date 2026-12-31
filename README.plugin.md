# weirdan/psalm-plugin-skeleton

A [Psalm](https://psalm.dev) plugin for ... <!-- name the library, and say in one sentence what Psalm finds or knows with it -->

## Installation

```shell
composer require --dev weirdan/psalm-plugin-skeleton
vendor/bin/psalm-plugin enable weirdan/psalm-plugin-skeleton
```

## Configuration

Options go inside the element that `psalm-plugin enable` added to `psalm.xml`:

```xml
<pluginClass class="Weirdan\PsalmPluginSkeleton\Plugin">
    <!-- the options of the plugin; delete this section when it has none -->
</pluginClass>
```

## What it does

- ...

## Development

```shell
composer install
composer check   # Psalm on the plugin itself, then the fixtures in tests/psalm
```

Made from [psalm/psalm-plugin-skeleton](https://github.com/psalm/psalm-plugin-skeleton), whose README is the guide for authors.
