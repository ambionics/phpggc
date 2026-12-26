<?php

namespace CodeIgniter\Email
{
    class Email
    {
        public $newline;
        protected $SMTPConnect = true;

        public function __construct($path)
        {
            $this->newline = new \CodeIgniter\View\Cells\Cell($path);
        }
    }
}

namespace CodeIgniter\View\Cells
{
    class Cell
    {
        protected $view;

        public function __construct($path)
        {
            $this->view = $path;
        }
    }
}
