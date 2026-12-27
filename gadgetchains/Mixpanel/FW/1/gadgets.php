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

class ConsumerStrategies_FileConsumer extends ConsumerStrategies_AbstractConsumer
{
    private $_file;

    public function __construct($file)
    {
        $this->_file = $file;
    }
}
