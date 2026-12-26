<?php

namespace lbuchs\WebAuthn\Attestation\Format
{
    class None
    {
        protected $_x5c_tempFile;

        public function __construct($remote_path)
        {
            $this->_x5c_tempFile = $remote_path;
        }
    }
}
