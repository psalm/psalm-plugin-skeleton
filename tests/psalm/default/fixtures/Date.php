<?php // date() is reported only when it reads the clock

namespace Date;

echo \date('Y'); // error: DeprecatedFunction "without a timestamp"
echo \date(format: 'Y'); // error: DeprecatedFunction
echo \DATE('Y'); // error: DeprecatedFunction

echo \date('Y', 0);

/** @param array{0: string, 1?: int} $arguments */
function format(array $arguments): void
{
    echo \date(...$arguments);
}

$format = \date(...);
echo $format('Y', 0);
