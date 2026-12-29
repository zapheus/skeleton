<?php

namespace App\Zapheus;

use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;

/**
 * @package App
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class MappingsProvider implements Provider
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
        // Define dependencies below using the $container->set() method.
        // Check line 67 of Zapheus\Container\Container for the snippet.

        return $container;
    }
}
