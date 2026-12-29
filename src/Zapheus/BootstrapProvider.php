<?php

namespace App\Zapheus;

use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;
use Zapheus\Provider\Config;

/**
 * @package App
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BootstrapProvider implements Provider
{
    /**
     * Full path for the configuration directory.
     *
     * @var string
     */
    protected $config;

    /**
     * An array of loaded providers.
     *
     * @var string[]
     */
    protected $providers = array();

    /**
     * Initializes the provider instance.
     *
     * @param string $root
     * @param string $config
     */
    public function __construct($root, $config = 'app/config')
    {
        $dotenv = new \Dotenv\Dotenv($root);

        $dotenv->load();

        $this->config = $root . $config;
    }

    /**
     * Registers the bindings in the container.
     *
     * @param \Zapheus\Contract\Container\Writable $container
     *
     * @return \Zapheus\Contract\Container\Writable
     */
    public function register(Writable $container)
    {
        $config = new Config;

        $config->load($this->config);

        $container->set(Provider::CONFIG, $config);

        $providers = $config->get('providers.zapheus');

        foreach ($providers as $provider)
        {
            $string = is_string($provider) === true;

            $string === true && $provider = new $provider;

            $container = $provider->register($container);

            $this->providers[] = get_class($provider);
        }

        return $container;
    }
}
