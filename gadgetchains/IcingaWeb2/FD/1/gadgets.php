<?php

namespace Icinga\File\Storage;

class TemporaryLocalFileStorage
{
    protected $baseDir;

    public function __construct($path)
    {
        $this->baseDir = $path;
    }
}
