<?php // The stub: Container::make() returns an object of the class it is given

declare(strict_types=1);

use Acme\Library\Container;

use function Psalm\Testing\assertType;

$container = new Container();

assertType('Container', $container->make(Container::class));
$container->make('Nope'); // error: ArgumentTypeCoercion, UndefinedClass
