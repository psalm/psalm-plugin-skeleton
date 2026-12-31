<?php // The hook: Container::get() returns the class that psalm.xml configures for the id

declare(strict_types=1);

namespace Hook;

use Acme\Library\Container;

use function Psalm\Testing\assertType;

function fromLiteral(Container $container): void
{
    assertType('\Acme\Library\Mailer', $container->get('mailer'));
    $container->get('mailer')->send('a@example.org');
}

function unknownId(Container $container): void
{
    $container->get('nope'); // error: UnknownService "Service 'nope' is not configured"
}

function notLiteral(Container $container, string $id): void
{
    assertType('object', $container->get($id));
}

function suppressed(Container $container): void
{
    /** @psalm-suppress UnknownService */
    $container->get('nope');
}
