<?php

namespace Weirdan\PsalmPluginSkeleton;

use Psalm\Plugin\PluginEntryPointInterface;
use Psalm\Plugin\PluginFileReads;
use Psalm\Plugin\PluginFileReadsInterface;
use Psalm\Plugin\RegistrationInterface;

/** @api */
final class Plugin implements PluginEntryPointInterface, PluginFileReadsInterface
{
    private const HOOKS = [
        Hooks\CurrentDateHandler::class,
    ];

    /** The files of the analysed project that the plugin opens itself: none */
    #[\Override]
    public function getFileReads(?\SimpleXMLElement $config = null): PluginFileReads
    {
        return PluginFileReads::only([]);
    }

    /** @param \SimpleXMLElement|null $config what the user wrote inside of <pluginClass> in psalm.xml */
    #[\Override]
    public function __invoke(RegistrationInterface $registration, ?\SimpleXMLElement $config = null): void
    {
        $stubs = glob(__DIR__ . '/../stubs/*.phpstub');
        foreach ($stubs === false ? [] : $stubs as $stub) {
            $registration->addStubFile($stub);
        }

        foreach (self::HOOKS as $hook) {
            class_exists($hook); // Psalm only registers a loaded class
            $registration->registerHooksFromClass($hook);
        }
    }
}
