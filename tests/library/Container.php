<?php

declare(strict_types=1);

namespace Acme\Library;

use OutOfBoundsException;

/**
 * tests/library stands for the library that the plugin is for. In a real plugin the library is a package
 * in vendor/ (`composer require --dev acme/library`): delete this directory and its line in composer.json.
 */
class Container
{
    /** @var array<string, object> */
    private array $services = [];

    public function set(string $id, object $service): void
    {
        $this->services[$id] = $service;
    }

    public function get(string $id): object
    {
        return $this->services[$id] ?? throw new OutOfBoundsException($id);
    }

    public function make(string $class): object
    {
        /** @psalm-suppress MixedMethodCall, InvalidStringClass */
        $object = new $class();
        \assert(\is_object($object));

        return $object;
    }
}
