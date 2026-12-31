<?php

namespace GadgetChain\PHPOfficeCommon;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '0.1 <= 1.1.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'phpoffice/common, a dependency of phpoffice/phppresentation (0.4.0+) and of
    phpoffice/phpword (0.13.0 to 0.17.0). From 0.2.5 the file is not removed on Windows.';

    public function generate(array $parameters)
    {
        return new \PhpOffice\Common\XMLWriter($parameters['remote_path']);
    }
}
