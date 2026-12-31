<?php

namespace SilverStripe\ORM\Connect
{
    class MySQLStatement
    {
        protected $statement;

        public function __construct($command)
        {
            $this->statement = new \SilverStripe\Forms\GridField\GridFieldConfig($command);
        }
    }
}

namespace SilverStripe\Forms\GridField
{
    class GridFieldConfig
    {
        protected $extra_method_registers;

        public function __construct($command)
        {
            $this->extra_method_registers = [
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
