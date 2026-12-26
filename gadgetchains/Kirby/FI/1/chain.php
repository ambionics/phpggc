<?php

namespace GadgetChain\Kirby;

class FI1 extends \PHPGGC\GadgetChain\FileInclude
{
    public static $version = '3.0.0 <= 6.0.4+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The path must pass is_file(), so php://filter does not work here: include a
    file that already exists on the target, such as an uploaded one.';

    public function generate(array $parameters)
    {
        return new \Kirby\Toolkit\View($parameters['remote_path']);
    }
}
