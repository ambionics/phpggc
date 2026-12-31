<?php

namespace JakubOnderka\PhpParallelLint
{
    class FileWriter
    {
        protected $logFile;
        protected $buffer;

        public function __construct($logFile, $buffer)
        {
            $this->logFile = $logFile;
            $this->buffer = $buffer;
        }
    }
}
