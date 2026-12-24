<?php

namespace Fuel\Core
{
    class Image_Imagemagick
    {
        protected $image_temp;

        public function __construct($file)
        {
            $this->image_temp = $file;
        }
    }
}

