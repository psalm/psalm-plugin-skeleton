<?php

declare(strict_types=1);

namespace Weirdan\PsalmPluginSkeleton;

use Override;
use Psalm\Plugin\PluginEntryPointInterface;
use Psalm\Plugin\PluginFileReads;
use Psalm\Plugin\PluginFileReadsInterface;
use Psalm\PluginRegistrationSocket;
use SimpleXMLElement;

use function class_exists;
use function glob;

/**
 * The entry point: `extra.psalm.pluginClass` of composer.json names this class,
 * and Psalm calls it once on every start.
 *
 * @api
 */
final class Plugin implements PluginEntryPointInterface, PluginFileReadsInterface
{
    private const HANDLERS = [
        Hooks\ContainerGetReturnTypeProvider::class,
    ];

    /**
     * @param SimpleXMLElement|null $config the elements inside <pluginClass> of the psalm.xml of the user, if any
     */
    #[Override]
    public function __invoke(PluginRegistrationSocket $registration, ?SimpleXMLElement $config = null): void
    {
        // Stubs: types that the library does not declare itself.
        $stubs = glob(__DIR__ . '/../stubs/*.phpstub');
        foreach ($stubs === false ? [] : $stubs as $stub) {
            $registration->addStubFile($stub);
        }

        // Hooks: what a stub cannot say.
        foreach (self::HANDLERS as $handler) {
            class_exists($handler); // Psalm only registers a class that is already loaded
            $registration->registerHooksFromClass($handler);
        }

        // Options. Psalm forks its workers after this method, so what a handler needs is set here.
        Hooks\ContainerGetReturnTypeProvider::configure($registration, $config);
    }

    /**
     * The files of the analyzed project that this plugin opens itself. Psalm keys its caches on them.
     *
     * `only([])` is a promise: no file at all. It stops being true on the day the plugin reads a config file
     * of the project, includes one of its files, or loads one of its classes (`class_exists()`, reflection).
     * Name the files then, or return `PluginFileReads::atLeast([...])` when you cannot name them all.
     */
    #[Override]
    public function getFileReads(?SimpleXMLElement $config = null): PluginFileReads
    {
        return PluginFileReads::only([]);
    }
}
