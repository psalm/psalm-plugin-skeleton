<?php

declare(strict_types=1);

namespace Weirdan\PsalmPluginSkeleton\Hooks;

use Override;
use Psalm\CodeLocation;
use Psalm\IssueBuffer;
use Psalm\Plugin\EventHandler\Event\MethodReturnTypeProviderEvent;
use Psalm\Plugin\EventHandler\MethodReturnTypeProviderInterface;
use Psalm\PluginRegistrationSocket;
use Psalm\Type\Atomic\TNamedObject;
use Psalm\Type\Union;
use SimpleXMLElement;
use Weirdan\PsalmPluginSkeleton\Issues\UnknownService;

/**
 * `$container->get('mailer')` returns the class that psalm.xml configures for the id `mailer`.
 * A stub cannot say that: the answer is not in the code, it is in the configuration.
 */
final class ContainerGetReturnTypeProvider implements MethodReturnTypeProviderInterface
{
    /** @var array<string, string> id => class name */
    private static array $services = [];

    /**
     * Reads the `<service id="mailer" class="Acme\Library\Mailer"/>` elements inside <pluginClass>.
     * Handlers are static, so a static property is where their options live.
     */
    public static function configure(PluginRegistrationSocket $registration, ?SimpleXMLElement $config): void
    {
        self::$services = [];
        foreach ($config->service ?? [] as $service) {
            $class = (string) $service['class'];
            self::$services[(string) $service['id']] = $class;

            // Psalm only knows the classes that the analyzed code names. A class that only the plugin names,
            // as the return type of a hook, has to be queued, or Psalm reports it as an UndefinedClass.
            $registration->codebase->queueClassLikeForScanning($class);
        }
    }

    /**
     * The class as a string, not as `Container::class`: the plugin must load without the library.
     */
    #[Override]
    public static function getClassLikeNames(): array
    {
        return ['Acme\Library\Container'];
    }

    /**
     * Null means "I do not know": Psalm then uses the declared return type.
     */
    #[Override]
    public static function getMethodReturnType(MethodReturnTypeProviderEvent $event): ?Union
    {
        if ($event->getMethodNameLowercase() !== 'get') {
            return null;
        }

        $id_argument = $event->getCallArgs()[0]->value ?? null;
        if ($id_argument === null) {
            return null;
        }

        // The type Psalm inferred for the argument: only a literal string names one service.
        $id_type = $event->getSource()->getNodeTypeProvider()->getType($id_argument);
        if ($id_type === null || !$id_type->isSingleStringLiteral()) {
            return null;
        }

        $id = $id_type->getSingleStringLiteral()->value;
        if (isset(self::$services[$id])) {
            return new Union([new TNamedObject(self::$services[$id])]);
        }

        // An issue of the plugin itself. maybeAdd() respects @psalm-suppress and <issueHandlers>.
        IssueBuffer::maybeAdd(
            new UnknownService(
                "Service '$id' is not configured for this plugin in psalm.xml",
                new CodeLocation($event->getSource(), $id_argument),
            ),
            $event->getSource()->getSuppressedIssues(),
        );

        return null;
    }
}
