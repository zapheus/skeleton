<?php

namespace App\Zapheus;

use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;
use Zapheus\Routing\Dispatcher;
use Zapheus\Routing\Router;

/**
 * @package App
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class DispatcherProvider implements Provider
{
    const DISPATCHER = 'Zapheus\Contract\Routing\Dispatcher';

    /**
     * An array of Zapheus\Contract\Routing\Router instances.
     *
     * @var string[]
     */
    protected $routers = array('App\Example\RouteCollection');

    /**
     * Registers the bindings in the container.
     *
     * @param \Zapheus\Contract\Container\Writable $container
     *
     * @return \Zapheus\Contract\Container\Writable
     */
    public function register(Writable $container)
    {
        $routes = array();

        foreach ($this->routers as $router)
        {
            $item = $container->get($router);

            $current = $item->routes();

            $routes = array_merge($routes, $current);
        }

        $router = new Router($routes);

        $dispatcher = new Dispatcher($router);

        return $container->set(self::DISPATCHER, $dispatcher);
    }
}
