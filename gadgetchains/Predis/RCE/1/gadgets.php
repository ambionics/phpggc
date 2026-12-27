<?php

namespace Predis\Connection
{
    class StreamConnection
    {
        protected $resource;

        public function __construct($resource)
        {
            $this->resource = $resource;
        }
    }
}

namespace Predis\Command\Container
{
    class ACL
    {
        protected $client;

        public function __construct($client)
        {
            $this->client = $client;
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

namespace Predis\Command
{
    class RedisFactory
    {
        protected $processor;

        public function __construct($processor)
        {
            $this->processor = $processor;
        }
    }
}

namespace Predis\Command\Processor
{
    class KeyPrefixProcessor
    {
        private $commands;

        public function __construct($callable)
        {
            $this->commands = ['ACL' => $callable];
        }
    }
}

namespace Predis\Consumer\PubSub
{
    class DispatcherLoop
    {
        protected $consumer;
        protected $callbacksDictionary;

        public function __construct($command)
        {
            $message = new \stdClass();
            $message->kind = 'message';
            $message->channel = 'x';
            $message->payload = $command;

            $this->consumer = [$message];
            $this->callbacksDictionary = ['x' => 'system'];
        }
    }
}
