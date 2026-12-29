<?php

namespace App\Zapheus;

use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;

/**
 * @package App
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class FrameworkProvider implements Provider
{
    /**
     * Class name of the bridge provider.
     *
     * @var string
     */
    protected $provider = '';

    /**
     * Configuration path for the providers.
     *
     * @var string
     */
    protected $providers = '';

    /**
     * Registers the bindings in the container.
     *
     * @param \Zapheus\Contract\Container\Writable $container
     *
     * @return \Zapheus\Contract\Container\Writable
     */
    public function register(Writable $container)
    {
        $config = $container->get(Provider::CONFIG);

        if (class_exists($this->provider) === true)
        {
            $providers = $config->get($this->providers, array());

            $provider = new $this->provider($providers);

            $container = $provider->register($container);
        }

        return $container;
    }
}
