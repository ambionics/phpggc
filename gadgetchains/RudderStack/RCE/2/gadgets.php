<?php

abstract class Rudder_Consumer
{
    protected $options = [];
    protected $secret = 'x';
}

abstract class Rudder_QueueConsumer extends Rudder_Consumer
{
    protected $queue;
    protected $dataPlaneUrl;

    public function __construct($command)
    {
        // One message, so that flush() sends a batch. flushBatch() reads the library keys.
        $this->queue = [['context' => ['library' => ['name' => 'x', 'version' => 'x']]]];
        // flushBatch() puts the data plane URL between single quotes in a curl command line.
        // The quote is closed, curl is silenced and the rest of the line is commented out.
        $this->dataPlaneUrl = "'>/dev/null 2>&1;" . $command . ' #';
    }
}

class Rudder_Consumer_ForkCurl extends Rudder_QueueConsumer
{
}
