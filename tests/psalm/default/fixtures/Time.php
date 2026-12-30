<?php // time() is deprecated and keeps its type

namespace Time;

use function Psalm\Testing\assertType;

assertType('int<1, max>', \time()); // error: DeprecatedFunction "The function time"
