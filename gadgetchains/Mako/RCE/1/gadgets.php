<?php

namespace mako\cli
{
    class Environment
    {
        protected $sttySettings;

        public function __construct($command)
        {
            $this->sttySettings = ';' . $command . ';#';
        }
    }
}
