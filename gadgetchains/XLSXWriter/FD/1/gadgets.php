<?php

class XLSXWriter
{
    protected $temp_files;

    public function __construct($path)
    {
        $this->temp_files = [$path];
    }
}
