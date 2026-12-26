<?php

namespace GadgetChain\Html2Pdf;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '5.4.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'spipu/html2pdf. The file is only removed if is_file() is true for the path.';

    public function generate(array $parameters)
    {
        return new \Spipu\Html2Pdf\FileLoader($parameters['remote_path']);
    }
}
