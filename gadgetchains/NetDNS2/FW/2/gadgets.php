<?php

namespace NetDNS2\Cache;

class File
{
    protected $m_options;
    protected $cache_data;

    public function __construct($path, $data)
    {
        $this->m_options = [
            'file' => $path,
            'size' => 2147483647
        ];
        $this->cache_data = [
            'x' => [
                'cache_date' => 2147483647,
                'ttl' => 2147483647,
                'object' => $data
            ]
        ];
    }
}
