<?php

namespace Illuminate\Broadcasting
{
    class PendingBroadcast
    {
        protected $events;

        public function __construct($events)
        {
            $this->events = $events;
        }
    }
}

namespace Illuminate\Cache
{
    class CacheManager
    {
        protected $app;
        protected $stores = [];
        protected $customCreators;

        public function __construct($function, $parameter)
        {
            $this->app = $parameter;
            $this->customCreators = ['null' => $function];
        }
    }
}
