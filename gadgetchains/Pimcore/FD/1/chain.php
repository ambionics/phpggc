<?php

namespace GadgetChain\Pimcore;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '6.9.6 <= 2026.4.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';

    public function generate(array $parameters)
    {
        return new \Pimcore\Document\Adapter\Ghostscript($parameters['remote_path']);
    }
}
