<?php

namespace GadgetChain\SnappyMail;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '2.35.0 <= 3.3.3+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';

    public function generate(array $parameters)
    {
        return new \SnappyMail\File\Temporary($parameters['remote_path']);
    }
}
