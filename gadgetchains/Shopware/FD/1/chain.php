<?php

namespace GadgetChain\Shopware;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '6.7.17.0 <= 6.7.17.1+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';

    public function generate(array $parameters)
    {
        return new \Shopware\Core\Content\ImportExport\Processing\Writer\CsvFileWriter($parameters['remote_path']);
    }
}
