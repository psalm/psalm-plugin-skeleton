<?php

declare(strict_types=1);

namespace Acme\Library;

final class Mailer
{
    public function send(string $to): bool
    {
        return $to !== '';
    }
}
