<?php

namespace GadgetChain\XLSXWriter;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '0.20 <= 0.39+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'mk-j/php_xlsxwriter. The class is also bundled, under the same name, by
    applications such as iTop.';

    public function generate(array $parameters)
    {
        return new \XLSXWriter($parameters['remote_path']);
    }
}
