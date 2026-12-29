<?php

namespace App\Example;

use Zapheus\Contract\Renderer\Renderer;

/**
 * @package App
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class TestController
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
     * Greets you with a "lorem ipsum" text.
     *
     * @return string
     */
    public function greet()
    {
        return $this->renderer->render('test');
    }
}
