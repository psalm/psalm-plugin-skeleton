# Rules

- Fix the root cause, not the symptom. Name the layer that owns the bug: a wrong type of PHP or a bug of Psalm belongs in [vimeo/psalm](https://github.com/vimeo/psalm), a wrong docblock in the library. No `@psalm-suppress`, no baseline and no special case to get `composer check` green.
- No new false positives. A hook that is not sure reports nothing, a type provider returns `null`.
- A stub before a hook.
- A fixture fails without the change: see it fail once.
- Run `composer check` before you finish.

Read the [traps](https://github.com/psalm/psalm-plugin-skeleton#traps) before you write a stub or a hook.
