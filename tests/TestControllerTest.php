<?php

namespace App;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class TestControllerTest extends AbstractTestCase
{
    /**
     * @return void
     *
     * @runInSeparateProcess
     */
    public function test_passed_if_text_is_returned()
    {
        $expect = 'Lorem ipsum dolor sit amet.';

        $response = $this->request('GET', '/test');

        $actual = $response->getBody();

        $this->assertEquals($expect, $actual);
    }
}
