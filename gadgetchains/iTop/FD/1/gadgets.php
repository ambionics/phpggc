<?php

class DisplayableGraph
{
    protected $aTempImages;

    public function __construct($path)
    {
        $this->aTempImages = [$path];
    }
}
