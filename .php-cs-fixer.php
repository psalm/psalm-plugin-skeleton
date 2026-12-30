<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setUnsupportedPhpVersionAllowed(true)
    ->setRules([
        '@PER-CS3x0' => true,
        'no_unused_imports' => true,
        'ordered_imports' => true,
    ])
    ->setFinder(
        (new PhpCsFixer\Finder())
            ->in([__DIR__ . '/src', __DIR__ . '/tests'])
            ->exclude('psalm') // the line numbers and odd code of fixtures are what they test
            ->append([__FILE__]),
    );
