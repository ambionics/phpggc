<?php

namespace Sylius\Component\Payment\Model
{
    class PaymentMethod
    {
        protected $translationsCache;
        protected $currentLocale = 'x';

        public function __construct($remote_path)
        {
            $this->translationsCache = new \Gedmo\References\LazyCollection($remote_path);
        }
    }
}

namespace Gedmo\References
{
    class LazyCollection
    {
        private $callback;

        public function __construct($remote_path)
        {
            $this->callback = [
                new \Doctrine\Migrations\Configuration\Connection\ConfigurationFile($remote_path),
                'getConnection'
            ];
        }
    }
}

namespace Doctrine\Migrations\Configuration\Connection
{
    class ConfigurationFile
    {
        private $filename;

        public function __construct($remote_path)
        {
            $this->filename = $remote_path;
        }
    }
}
