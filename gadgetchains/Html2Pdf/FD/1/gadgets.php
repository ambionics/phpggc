<?php

namespace Spipu\Html2Pdf
{
    class FileLoader
    {
        private $temporaryFiles = [];

        public function __construct($remote_path)
        {
            $this->temporaryFiles = [$remote_path];
        }
    }
}
