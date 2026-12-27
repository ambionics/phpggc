<?php

namespace GadgetChain\DokuWiki;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '2025-05-14 <= 2026-07-14d+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'If remote_path is a directory, it is removed with everything it contains.';

    public function generate(array $parameters)
    {
        return new \dokuwiki\plugin\extension\Installer($parameters['remote_path']);
    }
}
