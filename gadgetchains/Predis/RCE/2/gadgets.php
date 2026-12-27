<?php

namespace Predis\Response\Iterator
{
    class MultiBulkTuple
    {
        private $iterator;

        public function __construct($iterator)
        {
            $this->iterator = $iterator;
        }
    }
}

namespace Predis
{
    class Client
    {
        private $commands;

        public function __construct($commands)
        {
            $this->commands = $commands;
        }
    }
}

namespace Predis\Connection
{
    class Factory
    {
        private $defaults = false;
        protected $schemes;

        public function __construct($callable)
        {
            $this->schemes = ['tcp' => $callable];
        }
    }
}

namespace Predis\Cluster\Distributor
{
    class HashRing
    {
        private $nodeHashCallback = 'system';
        private $nodes;

        public function __construct($command)
        {
            $this->nodes = [['object' => $command, 'weight' => 1]];
        }
    }
}
