<?php

namespace GuzzleHttp
{
    class Collection
    {
        protected $data;
    }

    class Query extends Collection
    {
        private $aggregator;

        public function __construct($function, $parameter)
        {
            $this->aggregator = $function;
            $this->data = $parameter;
        }
    }
}

namespace GuzzleHttp\Stream
{
    class LazyOpenStream
    {
        private $filename;
        private $mode = 'r';

        public function __construct($filename)
        {
            $this->filename = $filename;
        }
    }
}

namespace GuzzleHttp\Cookie
{
    class CookieJar
    {
        private $cookies;

        public function __construct($cookies)
        {
            $this->cookies = $cookies;
        }
    }

    class FileCookieJar extends CookieJar
    {
    }
}
