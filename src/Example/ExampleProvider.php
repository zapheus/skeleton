<?php

namespace App\Example;

use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;
use Zapheus\Renderer\RendererProvider;

/**
 * @package App
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ExampleProvider implements Provider
{
    /**
     * Registers the bindings in the container.
     *
     * @param \Zapheus\Contract\Container\Writable $container
     *
     * @return \Zapheus\Contract\Container\Writable
     */
    public function register(Writable $container)
    {
        /** @var \Zapheus\Contract\Renderer\Renderer */
        $renderer = $container->get(RendererProvider::RENDERER);

        $greet = new GreetController($renderer);

        $test = new TestController($renderer);

        $container->set(get_class($greet), $greet);

        $container->set(get_class($test), $test);

        $router = new RouteCollection;

        return $container->set(get_class($router), $router);
    }
}
