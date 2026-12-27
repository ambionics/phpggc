<?php

namespace
{
    class ExcelExporter
    {
        protected $sState;

        public function __construct($function, $parameter)
        {
            $this->sState = new \GuzzleHttp\Psr7\FnStream($function, $parameter);
        }
    }
}

namespace GuzzleHttp\Psr7
{
    class FnStream
    {
        public $_fn___toString;

        public function __construct($function, $parameter)
        {
            $this->_fn___toString = [
                new \GuzzleHttp\HandlerStack($function, $parameter),
                'resolve'
            ];
        }
    }
}

namespace GuzzleHttp
{
    class HandlerStack
    {
        private $handler;
        private $stack;
        private $cached;

        public function __construct($function, $parameter)
        {
            $this->handler = $parameter;
            $this->stack = [[$function]];
        }
    }
}
