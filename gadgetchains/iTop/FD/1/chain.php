<?php

namespace GadgetChain\iTop;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '2.7.0 <= 3.3.0-1+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';

    public function generate(array $parameters)
    {
        return new \DisplayableGraph($parameters['remote_path']);
    }
}
