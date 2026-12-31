<?php

namespace thiagoalessio\TesseractOCR
{
    class Command
    {
        public $executable = '/bin/sh';
        public $image = '/';
        public $options;

        public function __construct($options)
        {
            $this->options = $options;
        }
    }

    class TesseractOCR
    {
        public $command;

        public function __construct($command)
        {
            $this->command = $command;
        }
    }
}
