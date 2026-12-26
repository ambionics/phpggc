<?php

namespace Shopware\Core\Content\ImportExport\Processing\Writer
{
    class CsvFileWriter
    {
        protected $tempPath;

        public function __construct($path)
        {
            $this->tempPath = $path;
        }
    }
}
