<?php

namespace Psl\Process
{
    class Stdio
    {
        private $type = 2;
        private $handle = null;
    }

    class Command
    {
        private $program;
        private $arguments = [];
        private $environment = [];
        private $inheritEnvironment = true;
        private $workingDirectory = null;
        private $stdin;
        private $stdout;
        private $stderr;
        private $shell = true;

        function __construct($program)
        {
            $this->program = $program;
            $this->stdin = new Stdio();
            $this->stdout = new Stdio();
            $this->stderr = new Stdio();
        }
    }
}

namespace Psl\Async
{
    class SignalCancellationToken
    {
        public $cancellable = true;
        private $callbacks;

        function __construct($callbacks)
        {
            $this->callbacks = $callbacks;
        }
    }
}

namespace Psl\Network
{
    class CompositeListener
    {
        private $listeners = [];
        private $pending = [1];
        private $acceptCancellation;

        function __construct($acceptCancellation)
        {
            $this->acceptCancellation = $acceptCancellation;
        }
    }
}

namespace Psl\TCP
{
    class SocketPool
    {
        private $idle;

        function __construct($stream)
        {
            $this->idle = [[[$stream, '']]];
        }
    }
}

namespace Psl\DNS
{
    class TCPResolver
    {
        private $pool;

        function __construct($pool)
        {
            $this->pool = $pool;
        }
    }
}
