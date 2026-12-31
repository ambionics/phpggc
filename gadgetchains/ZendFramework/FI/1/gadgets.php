<?php

abstract class Zend_View_Abstract
{
    private $_path;

    public function __construct($remote_path)
    {
        $this->_path = ['script' => [$remote_path]];
    }
}

class Zend_View extends Zend_View_Abstract
{
}

class Zend_View_Helper_Navigation
{
    protected $_helpers;

    public function __construct($remote_path)
    {
        $this->_helpers = ['menu' => new Zend_View($remote_path)];
    }
}
