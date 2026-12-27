<?php

namespace Concrete\Core\Cache\Adapter
{
    class LaminasCacheDriver
    {
        protected $eventHandles;

        public function __construct($function, $parameter)
        {
            $this->eventHandles = new \Illuminate\Container\RewindableGenerator($function, $parameter);
        }
    }
}

namespace Illuminate\Container
{
    class RewindableGenerator
    {
        protected $generator;

        public function __construct($function, $parameter)
        {
            $this->generator = [new \GuzzleHttp\HandlerStack($function, $parameter), 'resolve'];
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
