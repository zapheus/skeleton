<?php

namespace App;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class GreetControllerTest extends AbstractTestCase
{
    /**
     * @return void
     *
     * @runInSeparateProcess
     */
    public function test_passed_if_greeting_is_returned()
    {
        $expect = 'Greetings, Stranger!';

        $response = $this->request('GET', '/');

        $actual = $response->getBody();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     *
     * @runInSeparateProcess
     */
    public function test_passed_if_scream_is_returned()
    {
        $expect = 'GREETINGS, STRANGER!';

        $response = $this->request('GET', '/scream');

        $actual = $response->getBody();

        $this->assertEquals($expect, $actual);
    }
}
