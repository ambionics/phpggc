<?php

namespace GadgetChain\DokuWiki;

class FW1 extends \PHPGGC\GadgetChain\FileWrite
{
    public static $version = '2026-07-14 <= 2026-07-14d+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The file gets the data followed by a line feed. A file named
    <remote_path>.tmp is written first, then renamed.';

    public function generate(array $parameters)
    {
        return new \dokuwiki\Search\Index\MemoryIndex(
            $parameters['remote_path'],
            $parameters['data']
        );
    }
}
