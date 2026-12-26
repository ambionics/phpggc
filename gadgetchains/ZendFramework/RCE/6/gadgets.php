<?php

abstract class Zend_View_Abstract
{
    private $_escape;

    public function __construct($function)
    {
        $this->_escape = $function;
    }
}

class Zend_View extends Zend_View_Abstract
{
}

class Zend_View_Helper_Gravatar
{
    public $view;
    protected $_options = [
        'img_size' => 'x',
        'default_img' => 'x',
        'rating' => 'x',
    ];
    protected $_email = 'x';
    protected $_attribs;

    public function __construct($function, $parameter)
    {
        $this->view = new Zend_View($function);
        $this->_attribs = [$parameter];
    }
}
