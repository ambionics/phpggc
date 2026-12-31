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
            $this->app = $parameter;
            $this->customCreators = ['c5_pdo_mysql' => $function];
        }
    }
}

namespace Illuminate\Support
{
    abstract class Manager
    {
        protected $app;
        protected $customCreators;
        protected $drivers = [];
    }
}
