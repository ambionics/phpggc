<?php

namespace Stash
{
    class Item
    {
        protected $data;
        protected $key;
        protected $stampedeRunning = true;
        protected $driver;

        public function __construct($key, $driver)
        {
            $this->key = $key;
            $this->driver = $driver;
        }
    }
}

namespace Stash\Driver
{
    class Redis
    {
        protected $redis;
        protected $keyCache = false;

        public function __construct($redis)
        {
            $this->redis = $redis;
        }
    }

    class FileSystem
    {
        protected $cachePath;
        protected $encoder;

        public function __construct($remote_path)
        {
            $this->cachePath = $remote_path;
            $this->encoder = new \Stash\Driver\FileSystem\NativeEncoder();
        }
    }
}

namespace Stash\Driver\FileSystem
{
    class NativeEncoder
    {
    }
}
