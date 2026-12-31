<?php

abstract class Segment_Consumer
{
    protected $options = [];
    protected $secret;
}

abstract class Segment_QueueConsumer extends Segment_Consumer
{
    protected $queue;
    protected $host;
    // 1.7.0 sleeps for this time after the batch.
    protected $flush_interval_in_mills = 0;

    public function __construct($command)
    {
        // One message, so that flush() sends a batch. The last 1.x releases read the library keys.
        $this->queue = [['context' => ['library' => ['name' => 'x', 'version' => 'x']]]];
        // Up to 1.6.1 flushBatch() puts the secret in the curl command line as it is.
        // The colon keeps curl from asking for a password.
        $this->secret = 'x: >/dev/null 2>&1;' . $command . ' #';
        // From 1.7.0 the secret is escaped, and the host is put between single quotes.
        $this->host = "'>/dev/null 2>&1;" . $command . ' #';
    }
}

class Segment_Consumer_ForkCurl extends Segment_QueueConsumer
{
}
