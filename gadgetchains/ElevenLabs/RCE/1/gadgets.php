<?php

namespace ElevenLabs\Utils
{
    class File
    {
        private $stream;
        private $ownsStream = true;
        private $streamReleased = false;

        public function __construct($stream)
        {
            $this->stream = $stream;
        }
    }
}

namespace GuzzleHttp\Psr7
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
            foreach ($methods as $name => $callable) {
                $this->{'_fn_' . $name} = $callable;
            }
        }
    }

    class CachingStream
    {
        private $remoteStream;
        private $skipReadBytes = 0;
        // Public on purpose: old 2.x releases keep it in the decorator trait, newer ones declare it private.
        public $stream;

        public function __construct($stream, $remoteStream)
        {
            $this->stream = $stream;
            $this->remoteStream = $remoteStream;
        }
    }
}
