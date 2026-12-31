<?php

namespace Twig\Profiler
{
    class Profile
    {
        private $template;
        private $name = 'x';
        private $type = 'x';
        private $starts = [];
        private $ends = [];
        private $profiles = [];

        public function __construct($command)
        {
            $this->template = new \Twig\Node\Node($command);
        }

        public function __serialize(): array
        {
            return [$this->template, $this->name, $this->type, $this->starts, $this->ends, $this->profiles];
        }
    }
}

namespace Twig\Node
{
    class Node
    {
        protected $nodes;
        protected $attributes = [];

        public function __construct($command)
        {
            $this->nodes = new \Symfony\Component\Console\Helper\TreeNode($command);
        }
    }
}

namespace Symfony\Component\Console\Helper
{
    class TreeNode
    {
        private $value = 'x';
        private $children;

        public function __construct($command)
        {
            $this->children = [[new TerminalInputHelper($command), 'finish']];
        }
    }

    class TerminalInputHelper
    {
        private $withStty = true;
        private $initialState;

        public function __construct($command)
        {
            $this->initialState = ';' . $command . ';#';
        }
    }
}
