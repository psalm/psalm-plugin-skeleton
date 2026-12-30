# Working conventions

Only what the code does not show. How to add a stub, a hook or a test, and the format of PR titles: [CONTRIBUTING.md](CONTRIBUTING.md).

## Rules

- No new false positives. A missed finding is acceptable.
- A hook that is not sure reports nothing, and a provider returns `null`. Any other answer replaces what Psalm knows:

  ```php
  echo date(...$arguments); // may have a timestamp: do not report it
  ```

- Prefer a stub to a hook.
- Fix a bug where it is. A wrong type of a PHP function belongs in [vimeo/psalm](https://github.com/vimeo/psalm), not in a stub.
- No baseline, and no `@psalm-suppress` to get `composer check` green.

## Traps

- Stubs load in order. A function that is declared again loses everything of the earlier declaration, taint annotations included: the last one wins. Copy that docblock first, then change it.
- A class that is declared again keeps the methods that the later stub leaves out. A method that it declares again takes the new signature.
- Psalm ignores a stub file that does not exist.
- One docblock tag per line. Psalm drops what follows the first tag:

  ```php
  /** @return int @deprecated */ // not deprecated
  ```

- Several processes analyse the files. A static property holds only what this process has seen, so the result depends on the order of the files and on `--threads`. Collect in `AfterCodebasePopulatedInterface`, before the analysis starts.
- A hook that opens files of the analysed project names them in `Plugin::getFileReads()`. Otherwise Psalm keeps old results when they change.
- `Psalm\Internal` changes without notice. Use the classes marked with `@api`.

## Tests

- A fixture has to fail without the change. Remove the stub or the hook for a moment and look.
- Next to each reported line, test a similar one that is not reported.
- Each worktree needs its own `vendor/` from `composer install`. With a link to another one, Psalm loads the plugin of the other checkout.
