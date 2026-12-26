<?php

namespace Psy\Readline\Hoa
{
    class FileDirectory
    {
        protected $_bucket;

        public function __construct($dir, $name, $data)
        {
            $this->_bucket = new \Illuminate\Pagination\CursorPaginator(
                new \Illuminate\Cache\PhpRedisLock($dir, $name, $data)
            );
        }
    }
}

namespace Illuminate\Pagination
{
    class CursorPaginator
    {
        protected $items;

        public function __construct($items)
        {
            $this->items = $items;
        }
    }
}

namespace Illuminate\Cache
{
    class PhpRedisLock
    {
        protected $name;
        protected $seconds = 1;
        protected $owner;
        protected $redis;

        public function __construct($dir, $name, $data)
        {
            $this->name = $name;
            $this->owner = $data;
            $this->redis = new \October\Rain\Assetic\Cache\FilesystemCache($dir);
        }
    }
}

namespace October\Rain\Assetic\Cache
{
    class FilesystemCache
    {
        protected $dir;

        public function __construct($dir)
        {
            $this->dir = $dir;
        }
    }
}
