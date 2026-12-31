<?php

namespace GadgetChain\PHPTmpFile;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '1.0.0 <= 1.3.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'mikehaertl/php-tmpfile, a dependency of mikehaertl/phpwkhtmltopdf and
    mikehaertl/php-pdftk.';

    public function generate(array $parameters)
    {
        return new \mikehaertl\tmp\File($parameters['remote_path']);
    }
}
