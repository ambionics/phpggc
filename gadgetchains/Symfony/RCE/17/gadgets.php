<?php

namespace Symfony\Component\RateLimiter\Policy
{
    class TokenBucket
    {
        // Five properties: __unserialize() takes its compatibility branch.
        private $id = 'x';
        private $tokens = 1;
        private $timer = 1.0;
        private $burstSize = 1;
        private $stringRate;

        public function __construct($function, $parameter)
        {
            $this->stringRate = new \Symfony\Component\HttpFoundation\Request($function, $parameter);
        }
    }
}

namespace Symfony\Component\HttpFoundation
{
    class Request
    {
        public $server;
        public $cookies = [];
        public $headers = '';
        protected $content = '';
        protected $requestUri = '/';
        protected $method = 'GET';

        public function __construct($function, $parameter)
        {
            $this->server = new \Symfony\Component\DependencyInjection\Argument\ServiceLocator($function, $parameter);
        }
    }
}

namespace Symfony\Component\DependencyInjection\Argument
{
    class ServiceLocator
    {
        private $factory;
        private $serviceMap;

        public function __construct($function, $parameter)
        {
            $this->factory = $function;
            $this->serviceMap = ['SERVER_PROTOCOL' => [$parameter]];
        }
    }
}
