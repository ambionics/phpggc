<?php

namespace AsyncAws\Core
{
    class Response
    {
        private $resolveResult;

        public function __construct($resolveResult)
        {
            $this->resolveResult = $resolveResult;
        }
    }
}

namespace AsyncAws\Core\Stream
{
    class CallableStream
    {
        private $content = 'passthru';
        private $chunkSize;

        public function __construct($command)
        {
            $this->chunkSize = $command;
        }
    }
}
