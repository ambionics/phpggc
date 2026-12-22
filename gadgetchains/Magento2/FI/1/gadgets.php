<?php

namespace Magento\Framework\Cache\Backend {
    class RemoteSynchronizedCache {
        private $remote;
        private $lockList = [];

        function __construct($remote, $lockList) {
            $this->remote = $remote;
            // Magento < 2.4.9 iterates the values of $lockList, >= 2.4.9 its keys.
            $this->lockList = [$lockList => $lockList];
        }
    }
}

namespace Magento\Framework\App\ObjectManager\ConfigLoader {
    class Compiled {
    }
}