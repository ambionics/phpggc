<?php

namespace yii\db
{
    class ColumnSchemaBuilder
    {
        protected $type = 'x';
        public $categoryMap;

        public function __construct($categoryMap)
        {
            $this->categoryMap = $categoryMap;
        }
    }
}

namespace yii\caching
{
    class ArrayCache
    {
        public $serializer;
        private $_cache;

        public function __construct($function, $parameter)
        {
            $this->serializer = [1 => $function];
            $this->_cache = ['x' => [$parameter, 0]];
        }
    }
}
