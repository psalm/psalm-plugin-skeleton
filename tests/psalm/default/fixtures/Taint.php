<?php // The stub: user input must not reach Database::query()

declare(strict_types=1);

namespace Taint;

use Acme\Library\Database;

use function Psalm\Testing\assertType;

function search(Database $database): void
{
    $name = $_GET['name'] ?? null;
    if (!\is_string($name)) {
        return;
    }

    $database->query("SELECT * FROM users WHERE name = '$name'"); // error: TaintedSql
    assertType('list<array<string, null|scalar>>', $database->query('SELECT * FROM users'));
}
