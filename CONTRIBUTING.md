# Contributing

`composer check` runs the code style, the fixtures and Psalm. `composer cs-fix` fixes the code style.

## Add a stub

A stub says what a docblock can say. Every `stubs/*.phpstub` file is loaded:

```php
/**
 * @deprecated It reads the system clock, use a Psr\Clock\ClockInterface
 *
 * @return positive-int
 */
function time(): int {}
```

Psalm writes a first version from the source of a library that Composer installed. Name its directory, otherwise classes that your code does not use are missing:

```shell
vendor/bin/psalm --generate-stubs=generated.phpstub vendor/acme/library/src
```

The file has everything that Psalm read, not only that library. Copy what you change to `stubs/acme.phpstub`, then delete the file. More: [stub files](https://psalm.dev/docs/running_psalm/plugins/authoring_plugins/#stub-files).

## Add a hook

A hook is for what depends on the call, such as the number or the value of its arguments. Add a class to `src/Hooks/` and to `Plugin::HOOKS`:

```php
final class CurrentDateHandler implements AfterEveryFunctionCallAnalysisInterface
```

| To | Implement |
|---|---|
| report a function call | `AfterEveryFunctionCallAnalysisInterface` |
| report an expression, a statement or a class | `AfterExpressionAnalysisInterface`, `AfterStatementAnalysisInterface`, `AfterClassLikeAnalysisInterface` |
| infer what a function returns | `FunctionReturnTypeProviderInterface` |
| infer what a method returns | `MethodReturnTypeProviderInterface` |

All of them: [Psalm API](https://psalm.dev/docs/running_psalm/plugins/authoring_plugins/#psalm-api).

## Add a test

Each file in `tests/psalm/default/fixtures/` is a test. Psalm analyses it and never runs it. Write a `?` where you want to see what Psalm says:

```php
<?php // time() is deprecated and keeps its type

namespace Time;

use function Psalm\Testing\assertType;

assertType('?', \time()); // error: ?
```

Fill it in and check the result, or run only this file:

```shell
vendor/bin/psalm-tester bless tests/psalm/default/fixtures/Time.php
vendor/bin/psalm-tester run tests/psalm/default/fixtures/Time.php
```

An error without a comment fails too, so code without comments is a test for "no false positive". More: [psalm/tester](https://github.com/psalm/psalm-tester#documentation).

## Pull requests

The PR title is a [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/) header, because release notes are built from PR titles:

```text
<type>(<scope>): <description>
```

Example: `fix(date): accept a call with unpacked arguments`

1. Pick the type by what the change does for plugin users. Take the first rule that matches:
    * `revert`: undoes an earlier change
    * `fix`: removes a false positive, a wrong inferred type or a crash
    * `feat`: adds a check, an option or a more precise type
    * `perf`: makes analysis faster without changing its results
    * otherwise the purpose: `refactor`, `test`, `docs`, `build` (dependencies), `ci` or `chore`
2. The scope is optional. Use the feature area.
3. Mark a change that users must act on with `!`: `feat!: drop support for PHP 8.2`.
4. Write the description in the imperative mood, start it with a lowercase letter, and leave out the final period and the issue number. Reference the issue in the PR body (`Fixes #123`).

Write the first release by hand: the notes of a draft are useful only after a published release. After that, a merge creates or updates the draft of the next one. `feat` and `!` raise the minor version, everything else the patch version. A maintainer checks the version and publishes it.
