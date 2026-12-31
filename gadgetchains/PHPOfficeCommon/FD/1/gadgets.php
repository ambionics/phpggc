<?php

namespace PhpOffice\Common;

class XMLWriter
{
    private $tempFileName;

    function __construct($tempFileName)
    {
        $this->tempFileName = $tempFileName;
    }
}
