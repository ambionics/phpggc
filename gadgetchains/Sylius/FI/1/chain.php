<?php

namespace GadgetChain\Sylius;

class FI1 extends \PHPGGC\GadgetChain\FileInclude
{
    public static $version = '1.10.18 <= 2.3.6+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Uses gedmo/doctrine-extensions and doctrine/migrations, both installed by Sylius.
    The file must exist: remote wrappers do not pass the file_exists() check.';

    public function generate(array $parameters)
    {
        return new \Sylius\Component\Payment\Model\PaymentMethod($parameters['remote_path']);
    }
}
