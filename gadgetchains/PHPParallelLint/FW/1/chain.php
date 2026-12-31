<?php

namespace GadgetChain\PHPParallelLint;

class FW1 extends \PHPGGC\GadgetChain\FileWrite
{
    public static $version = '0.3 <= 1.4.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Works with php-parallel-lint/php-parallel-lint and with its former name
    jakub-onderka/php-parallel-lint. The content is written as it is.';

    public function generate(array $parameters)
    {
        return new \JakubOnderka\PhpParallelLint\FileWriter(
            $parameters['remote_path'],
            $parameters['data']
        );
    }
}
