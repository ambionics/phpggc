<?php

namespace Concrete\Core\File\Service
{
    class VolatileDirectory
    {
        protected $filesystem;
        protected $path = 'x';

        public function __construct($function, $parameter)
        {
            $this->filesystem = new \Concrete\Core\Database\Driver\DriverManager($function, $parameter);
        }
    }
}

namespace Concrete\Core\Database\Driver
{
    class DriverManager extends \Illuminate\Support\Manager
    {
        public function __construct($function, $parameter)
        {
            $this->container = $parameter;
            $this->customCreators = ['concrete_pdo_mysql' => $function];
        }
    }
}

namespace Illuminate\Support
{
    abstract class Manager
    {
        protected $container;
        protected $customCreators;
        protected $drivers = [];
    }
}
