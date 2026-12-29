<?php

namespace App;

use App\Zapheus\BootstrapProvider;
use LegacyPHPUnit\TestCase;
use Zapheus\Http\Factory\Request as RequestFactory;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
abstract class AbstractTestCase extends TestCase
{
    /**
     * @var \Zapheus\Zapheus
     */
    protected $app;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $_SERVER = $this->server('GET', '/');

        $root = str_replace('tests', '', __DIR__);

        $zapheus = new \Zapheus\Zapheus;

        $bootstrap = new BootstrapProvider($root);

        $this->app = $zapheus->add($bootstrap);
    }

    /**
     * Creates a new request instance.
     *
     * @param string $method
     * @param string $uri
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    protected function request($method, $uri)
    {
        $server = $this->server($method, $uri);

        $factory = new RequestFactory;

        $factory->withServerParams($server);

        $request = $factory->make();

        return $this->app->handle($request);
    }

    /**
     * Returns an array for $_SERVER variables.
     *
     * @param string $method
     * @param string $uri
     *
     * @return string[]
     */
    protected function server($method, $uri)
    {
        $server = array('SERVER_PORT' => 8000);

        $server['REQUEST_METHOD'] = $method;

        $server['REQUEST_URI'] = $uri;

        $server['SERVER_NAME'] = 'roug.in';

        return $server;
    }
}
