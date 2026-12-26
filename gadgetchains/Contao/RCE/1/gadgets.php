<?php

namespace Contao\Database
{
    class Result
    {
        protected $resResult;

        public function __construct($command)
        {
            $this->resResult = new \Contao\FrontendTemplate($command);
        }
    }
}

namespace Contao
{
    class FrontendTemplate
    {
        protected $arrData;

        public function __construct($command)
        {
            $this->arrData = [
                'free' => [new \Symfony\Component\Console\Helper\TerminalInputHelper($command), 'finish']
            ];
        }
    }
}

namespace Symfony\Component\Console\Helper
{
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
