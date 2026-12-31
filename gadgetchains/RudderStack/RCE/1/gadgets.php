<?php

namespace Rudder\Consumer
{
    abstract class Consumer
    {
        protected $options = [];
        protected $secret = 'x';
    }

    abstract class QueueConsumer extends Consumer
    {
        protected $queue;
        protected $host;
        // Without compression flushBatch() runs a single command line.
        protected $compress_request = false;

        public function __construct($command)
        {
            // One message, so that flush() sends a batch. flushBatch() reads the library keys.
            $this->queue = [['context' => ['library' => ['name' => 'x', 'version' => 'x']]]];
            // flushBatch() puts the host between single quotes in a curl command line.
            // The quote is closed, curl is silenced and the rest of the line is commented out.
            $this->host = "'>/dev/null 2>&1;" . $command . ' #';
        }
    }

    class ForkCurl extends QueueConsumer
    {
    }
}
