<?php

namespace Spatie\TemporaryDirectory
{
    class TemporaryDirectory
    {
        protected $location;
        protected $name = '';
        protected $deleteWhenDestroyed = true;

        public function __construct($remote_path)
        {
            $this->location = $remote_path;
        }
    }
}
