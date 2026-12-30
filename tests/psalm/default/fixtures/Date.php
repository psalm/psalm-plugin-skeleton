<?php // date() is reported only when it reads the clock

namespace Date;

echo \date('Y'); // error: DeprecatedFunction "without a timestamp"
echo \date(format: 'Y'); // error: DeprecatedFunction

echo \date('Y', 0);

$arguments = ['Y', 0];
echo \date(...$arguments);

$format = \date(...);
echo $format('Y', 0);
