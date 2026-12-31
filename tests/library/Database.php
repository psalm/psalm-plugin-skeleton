<?php

declare(strict_types=1);

namespace Acme\Library;

final class Database
{
    /** @return list<array<string, scalar|null>> */
    public function query(string $sql): array
    {
        return $sql === '' ? [] : [['id' => 1]];
    }
}
