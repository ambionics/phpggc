<?php

namespace mikehaertl\tmp
{
    class File
    {
        public $delete = true;
        protected $_fileName;

        public function __construct($remote_path)
        {
            $this->_fileName = $remote_path;
        }
    }
}
