<?php

namespace GadgetChain\TemporaryDirectory;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '2.2.0 <= 2.4.1+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'spatie/temporary-directory. The path can also be a directory, which is
    then removed with everything it contains.';

    public function generate(array $parameters)
    {
        return new \Spatie\TemporaryDirectory\TemporaryDirectory($parameters['remote_path']);
    }
}
