<?php

class Base_MixpanelBase
{
    protected $_options = [];
}

abstract class Producers_MixpanelBaseProducer extends Base_MixpanelBase
{
    private $_queue;
    private $_consumer;

    public function __construct($consumer, $message)
    {
        $this->_options = ['max_batch_size' => 50];
        // One message, so that flush() hands a batch to the consumer.
        $this->_queue = [$message];
        $this->_consumer = $consumer;
    }
}

class Producers_MixpanelEvents extends Producers_MixpanelBaseProducer
{
}

abstract class ConsumerStrategies_AbstractConsumer extends Base_MixpanelBase
{
}

class ConsumerStrategies_CurlConsumer extends ConsumerStrategies_AbstractConsumer
{
    protected $_host;
    protected $_endpoint = '';
    protected $_protocol = '';
    protected $_fork = true;
    protected $_num_threads = 1;

    public function __construct($command)
    {
        // The URL is put between double quotes at the end of the curl command line.
        // The first quote closes it and curl is left with a URL that has no host.
        // The destructor tries again up to ten times when the command line fails,
        // so the last command is one that succeeds.
        $this->_host = '">/dev/null 2>&1;' . $command . "\ntrue #";
    }
}
