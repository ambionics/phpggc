<?php

namespace SnappyMail\File;

class Temporary
{
    protected $filename;

    public function __construct($path)
    {
        $this->filename = $path;
    }
}
