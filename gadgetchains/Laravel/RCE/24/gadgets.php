<?php

namespace Symfony\Component\String
{
    class UnicodeString
    {
        public $string;

        public function __construct($string)
        {
            $this->string = $string;
        }
    }
}

namespace Illuminate\Validation\Rules
{
    class ProhibitedIf
    {
        public $condition;

        public function __construct($condition)
        {
            $this->condition = $condition;
        }
    }
}

namespace Laravel\SerializableClosure
{
    class UnsignedSerializableClosure
    {
        public $serializable;

        public function __construct($serializable)
        {
            $this->serializable = $serializable;
        }
    }
}

namespace Laravel\SerializableClosure\Serializers
{
    class Native
    {
        public $use = [];
        public $function;
        public $scope = null;
        public $this = null;
        public $self = '00000000000000050000000000000000';

        public function __construct($code)
        {
            $this->function = 'static function () { ' . $code . ' }';
        }
    }
}
