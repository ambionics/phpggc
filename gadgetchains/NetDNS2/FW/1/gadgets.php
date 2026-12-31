<?php

class Net_DNS2_Cache_File
{
    protected $cache_file;
    protected $cache_data;
    protected $cache_size = 2147483647;

    public function __construct($path, $data)
    {
        $this->cache_file = $path;
        $this->cache_data = [
            'x' => [
                'cache_date' => 2147483647,
                'ttl' => 2147483647,
                'object' => $data
            ]
        ];
    }
}
