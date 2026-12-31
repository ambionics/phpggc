<?php

namespace DB
{
    class Jig
    {
        protected $dir = '/';
        protected $format = 1;
        protected $data;
        protected $lazy = true;

        public function __construct($path, $data)
        {
            $this->data = [ltrim($path, '/') => [$data]];
        }
    }
}
