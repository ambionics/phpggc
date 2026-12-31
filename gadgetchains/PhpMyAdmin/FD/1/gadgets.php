<?php

namespace PhpMyAdmin
{
    class File
    {
        // 5.1
        protected $name;
        protected $isTemp = true;
        // before 5.1
        public $_name;
        public $_is_temp = true;

        public function __construct($remote_path)
        {
            $this->name = $remote_path;
            $this->_name = $remote_path;
        }
    }
}
