<?php

namespace yii\db\mysql
{
    class ColumnSchemaBuilder
    {
        protected $type = 'x';
        public $comment = 'x';
        public $db;

        public function __construct($db)
        {
            $this->db = $db;
        }
    }
}

namespace yii\db
{
    class Connection
    {
        public $schemaMap;
        private $_driverName = 'x';

        public function __construct($callable)
        {
            $this->schemaMap = [
                'x' => ['class' => 'yii\log\Dispatcher', 'logger' => $callable]
            ];
        }
    }
}

namespace yii\rest
{
    class IndexAction
    {
        public $checkAccess;
        public $id;

        public function __construct($function, $parameter)
        {
            $this->checkAccess = $function;
            $this->id = $parameter;
        }
    }
}
