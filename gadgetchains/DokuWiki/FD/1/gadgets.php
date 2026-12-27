<?php

namespace dokuwiki\plugin\extension;

class Installer
{
    protected $temporary;

    public function __construct($path)
    {
        $this->temporary = [$path];
    }
}
