<?php

namespace Illuminate\Routing
{
    class RouteFileRegistrar
    {
        protected $router;
    }

    class PendingResourceRegistration
    {
        protected $registrar;
        protected $name;
        protected $controller;
        protected $options = [];
        protected $registered = false;

        public function __construct($path)
        {
            $this->registrar = new RouteFileRegistrar();
            $this->name = $path;
        }
    }
}
