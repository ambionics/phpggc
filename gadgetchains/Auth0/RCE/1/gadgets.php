<?php

namespace Auth0\SDK\API\Management\Utils
{
    class File
    {
        private $stream;

        public function __construct($stream)
        {
            $this->stream = $stream;
        }
    }
}

namespace Auth0\SDK\API\Management\Core\Pagination
{
    class CursorPager
    {
        private $request;
        private $getNextPage;
        private $getNextCursor;
        private $getItems;

        public function __construct($function, $parameter)
        {
            $this->getNextPage = $function;
            $this->request = $parameter;
            // Both are called with the return value and must return null for the pager to end quietly.
            $this->getItems = [new \ArrayObject(), 'append'];
            $this->getNextCursor = [new \ArrayObject(), 'append'];
        }
    }
}

namespace GuzzleHttp\Psr7
{
    class AppendStream
    {
        private $streams;
        private $seekable = true;
        private $current = 0;
        private $pos = 0;

        public function __construct($streams)
        {
            $this->streams = $streams;
        }
    }
}
