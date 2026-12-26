<?php

namespace Cake\Http
{
    class CallbackStream
    {
        protected $callback;

        public function __construct($function, $parameter)
        {
            $this->callback = [new \Cake\Controller\Controller($function, $parameter), 'loadModel'];
        }
    }
}

namespace Cake\Controller
{
    class Controller
    {
        protected $modelClass;
        protected $_modelFactories;
        protected $_modelType = 'Table';

        public function __construct($function, $parameter)
        {
            $this->modelClass = $parameter;
            $this->_modelFactories = ['Table' => $function];
        }
    }
}
