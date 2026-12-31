<?php

namespace Kirby\Toolkit
{
    class View
    {
        protected $file;
        protected $data = [];

        public function __construct($file)
        {
            $this->file = $file;
        }
    }
}
