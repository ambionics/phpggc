<?php

namespace
{
    class MassiveAction
    {
        // Public on purpose: GLPI 9.5 does not declare these properties, later versions declare them private.
        public $identifier = 0;
        public $fields_to_remove_when_reload;

        public function __construct($function, $parameter)
        {
            $this->fields_to_remove_when_reload = [
                new \GuzzleHttp\Psr7\FnStream($function, $parameter)
            ];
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
