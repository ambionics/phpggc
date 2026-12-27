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
        protected $profile;

        public function __construct($profile)
        {
            $this->profile = $profile;
        }
    }
}

namespace Predis\Profile
{
    abstract class RedisProfile
    {
        private $commands = ['DROP' => 'Predis\Command\ConnectionPing'];
        private $processor;

        public function __construct($processor)
        {
            $this->processor = $processor;
        }
    }

    class RedisVersion300 extends RedisProfile
    {
    }
}

namespace Predis\Command\Processor
{
    class KeyPrefixProcessor
    {
        private $prefix = 'x';
        private $commands;

        public function __construct($callable)
        {
            $this->commands = ['PING' => $callable];
        }
    }
}

namespace Predis\PubSub
{
    class DispatcherLoop
    {
        private $pubsub;
        protected $callbacks;

        public function __construct($command)
        {
            $message = new \stdClass();
            $message->kind = 'message';
            $message->channel = 'x';
            $message->payload = $command;

            $this->pubsub = [$message];
            $this->callbacks = ['x' => 'system'];
        }
    }
}
