<?php

namespace dokuwiki\Search\Index;

class MemoryIndex
{
    protected $filename;
    protected $isWritable = true;
    protected $data;
    protected $dirty = true;

    public function __construct($path, $data)
    {
        $this->filename = $path;
        $this->data = [$data];
    }
}
