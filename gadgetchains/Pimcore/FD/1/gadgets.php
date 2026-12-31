<?php

namespace Pimcore\Document\Adapter
{
    class Ghostscript
    {
        protected $tmpFiles;

        public function __construct($path)
        {
            $this->tmpFiles = [$path];
        }
    }
}
