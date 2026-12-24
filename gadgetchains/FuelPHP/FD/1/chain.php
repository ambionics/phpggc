<?php

namespace GadgetChain\FuelPHP;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '1.1 <= 1.2.1, 1.4 <= 1.9.0+';
    public static $vector = '__destruct';
    public static $author = 'reverseth';

    public function generate(array $parameters)
    {
        $file = $parameters['remote_path'];
        return new \Fuel\Core\Image_Imagemagick($file);

    }
}