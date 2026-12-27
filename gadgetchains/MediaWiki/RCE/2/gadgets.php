<?php

namespace
{
    class RedisLockManager
    {
        protected $locksHeld;

        public function __construct($function, $parameter)
        {
            $this->locksHeld = new \FSFileBackendDirList($function, $parameter);
        }
    }

    class FSFileBackendDirList
    {
        protected $iter;

        public function __construct($function, $parameter)
        {
            $this->iter = new \GuzzleHttp\Psr7\CachingStream($function, $parameter);
        }
    }
}

namespace GuzzleHttp\Psr7
{
    class CachingStream
    {
        private $stream;

        public function __construct($function, $parameter)
        {
            $this->stream = new \MediaWiki\Search\Entity\SearchResultThumbnail($function, $parameter);
        }
    }
}

namespace MediaWiki\Search\Entity
{
    class SearchResultThumbnail
    {
        private $size;

        public function __construct($function, $parameter)
        {
            $this->size = [new \GuzzleHttp\HandlerStack($function, $parameter), 'resolve'];
        }
    }
}

namespace GuzzleHttp
{
    class HandlerStack
    {
        private $handler;
        private $stack;
        private $cached;

        public function __construct($function, $parameter)
        {
            $this->handler = $parameter;
            $this->stack = [[$function]];
        }
    }
}
