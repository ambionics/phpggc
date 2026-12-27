<?php

namespace GadgetChain\IcingaWeb2;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '2.5.0 <= 2.14.1+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'remote_path must be a directory: it is removed with everything it contains.';

    public function generate(array $parameters)
    {
        return new \Icinga\File\Storage\TemporaryLocalFileStorage($parameters['remote_path']);
    }

    public function test_setup()
    {
        # The chain removes a directory, not a single file
        $directory = \PHPGGC\Util::rand_path('', '.test');
        mkdir($directory);
        touch($directory . '/file');
        mkdir($directory . '/directory');
        touch($directory . '/directory/file');

        return [
            'remote_path' => $directory
        ];
    }

    public function test_cleanup($arguments)
    {
        $directory = $arguments['remote_path'];

        if(!is_dir($directory))
            return;

        foreach([$directory . '/directory/file', $directory . '/file'] as $file)
            if(file_exists($file))
                unlink($file);
        if(is_dir($directory . '/directory'))
            rmdir($directory . '/directory');
        rmdir($directory);
    }
}
