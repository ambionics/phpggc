<?php

namespace Psr\Log
{
    class NullLogger
    {
    }
}

namespace Mcp\Client\Transport
{
    class StdioTransport
    {
        protected $initializeCallback = 'Fiber::suspend';
        protected $messageCallback = 'Fiber::suspend';
        protected $errorCallback = 'Fiber::suspend';
        protected $logger;
        private $command;
        private $args;
        private $cwd = null;
        private $env = null;

        function __construct($command, $args)
        {
            $this->command = $command;
            $this->args = $args;
            $this->logger = new \Psr\Log\NullLogger();
        }
    }
}

namespace Mcp\Server\Transport
{
    class CallbackStream
    {
        private $called = false;
        private $exception = null;
        private $callback;
        private $logger;

        function __construct($callback)
        {
            $this->callback = $callback;
            $this->logger = new \Psr\Log\NullLogger();
        }
    }
}
