<?php

namespace GadgetChain\OctoberCMS;

class FW1 extends \PHPGGC\GadgetChain\FileWrite
{
    public static $version = '3.0.75 <= 4.4.15+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'october/rain with laravel/framework, as in a default October CMS project.
    The directory of the remote path is created if it does not exist.';

    public function generate(array $parameters)
    {
        return new \Psy\Readline\Hoa\FileDirectory(
            dirname($parameters['remote_path']),
            basename($parameters['remote_path']),
            $parameters['data']
        );
    }
}
