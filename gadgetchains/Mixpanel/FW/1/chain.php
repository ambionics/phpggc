<?php

namespace GadgetChain\Mixpanel;

class FW1 extends \PHPGGC\GadgetChain\FileWrite
{
    public static $version = '1.0 <= 2.12.1+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The data is written JSON-encoded, as ["data"] and a newline: double quotes, slashes, newlines and non-ASCII characters are escaped. Data that is not valid UTF-8 is not written. The line is appended if the file exists.';

    public function generate(array $parameters)
    {
        $consumer = new \ConsumerStrategies_FileConsumer($parameters['remote_path']);

        return new \Producers_MixpanelEvents($consumer, $parameters['data']);
    }
}
