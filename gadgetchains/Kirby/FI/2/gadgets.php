<?php

namespace lbuchs\WebAuthn\Binary
{
    class ByteBuffer
    {
        public $data;

        public function __construct($file)
        {
            $this->data = new \Kirby\Toolkit\View($file);
        }
    }
}

namespace Kirby\Toolkit
{
    class View
    {
        protected $file;
        protected $data = [];

        public function __construct($file)
        {
            $this->file = $file;
        }
    }
}
