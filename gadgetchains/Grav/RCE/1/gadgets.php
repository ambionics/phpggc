<?php

namespace Grav\Framework\Psr7
{
    class Stream
    {
        protected $stream;

        public function __construct($command)
        {
            $this->stream = new \Grav\Common\Page\Medium\AudioMedium($command);
        }
    }
}

namespace Grav\Common\Page\Medium
{
    class AudioMedium
    {
        protected $alternatives;
        protected $medium_querystring;

        public function __construct($command)
        {
            $this->alternatives = [new \Grav\Common\Markdown\Parsedown()];
            $this->medium_querystring = [$command . ' #'];
        }
    }
}

namespace Grav\Common\Markdown
{
    class Parsedown
    {
        public $querystring = 'system';
    }
}
