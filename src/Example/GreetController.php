<?php

namespace App\Example;

use Zapheus\Contract\Renderer\Renderer;

/**
 * @package App
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class GreetController
{
    /**
     * @var \Zapheus\Contract\Renderer\Renderer
     */
    protected $renderer;

    /**
     * Initializes the HTTP controller instance.
     *
     * @param \Zapheus\Contract\Renderer\Renderer $renderer
     */
    public function __construct(Renderer $renderer)
    {
        $this->renderer = $renderer;
    }

    /**
     * Greets a specified name.
     *
     * @return string
     */
    public function greet($name = 'Stranger')
    {
        return $this->renderer->render('greet', compact('name'));
    }

    /**
     * Shouts the specified name.
     *
     * @return string
     */
    public function scream()
    {
        return strtoupper($this->greet());
    }
}
