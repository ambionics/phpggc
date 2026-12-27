<?php

namespace GuzzleHttp\Stream
{
    class BufferStream
    {
        private $hwm = 16384;
        private $buffer;

        public function __construct($buffer)
        {
            $this->buffer = $buffer;
        }
    }

    #[\AllowDynamicProperties]
    class FnStream
    {
        private $methods = [];

        public function __construct(array $methods)
        {
            foreach ($methods as $name => $fn) {
                $this->{'_fn_' . $name} = $fn;
            }
        }
    }

    class CachingStream
    {
        private $remoteStream;
        private $skipReadBytes = 0;
        public $stream;

        public function __construct($stream, $remoteStream)
        {
            $this->stream = $stream;
            $this->remoteStream = $remoteStream;
        }
    }
}
