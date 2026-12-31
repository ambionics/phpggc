<?php

class TCPDF
{
    protected $file_id = 'x';
    protected $imagekeys;

    public function __construct($function, $parameter)
    {
        $this->imagekeys = new PrestaShopCollection($function, $parameter);
    }
}

class PrestaShopCollection
{
    protected $definition;
    protected $query;
    protected $is_hydrated = false;

    public function __construct($function, $parameter)
    {
        $this->definition = ['table' => $parameter];
        $this->query = new SmartyLazyRegister($function);
    }
}

class SmartyLazyRegister
{
    protected $registry;

    public function __construct($function)
    {
        $this->registry = ['from' => $function];
    }
}
