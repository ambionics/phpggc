<?php

namespace Grav\Common\Page\Medium
{
    class ImageFile
    {
        protected $adapter;

        public function __construct($command)
        {
            $this->adapter = new AudioMedium($command);
        }
    }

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
