<?php

namespace Termwind\Components
{
    class Span
    {
        protected $output;
        protected $content = 'x';
        protected $styles;

        public function __construct($command)
        {
            $this->output = new \Symfony\Component\Console\Output\NullOutput();
            $this->styles = new \Termwind\ValueObjects\Styles($command);
        }
    }
}

namespace Termwind\ValueObjects
{
    class Styles
    {
        private $textModifiers;

        public function __construct($command)
        {
            $this->textModifiers = [
                [new \Symfony\Component\Console\Helper\TerminalInputHelper($command), 'finish']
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

namespace Symfony\Component\Console\Output
{
    class NullOutput
    {
    }
}
