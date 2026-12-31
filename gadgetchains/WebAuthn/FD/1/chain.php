<?php

namespace GadgetChain\WebAuthn;

class FD1 extends \PHPGGC\GadgetChain\FileDelete
{
    public static $version = '1.0.0 <= 2.2.0+';
    public static $vector = '__destruct';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'lbuchs/webauthn. The file is only removed if is_file() is true for the path.';

    public function generate(array $parameters)
    {
        return new \lbuchs\WebAuthn\Attestation\Format\None($parameters['remote_path']);
    }
}
