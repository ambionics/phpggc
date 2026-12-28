<?php

namespace PHPGGC\Enhancement;

class Enhancements
{
    private $enhancements;
    private $wrapper_first;

    public function __construct($enhancements, $wrapper_first = false)
    {
        $this->enhancements = $enhancements;
        $this->wrapper_first = $wrapper_first;
    }

    /**
     * Calls method $method on every enhancement.
     * The wrapper's process_serialized() runs last, unless $wrapper_first is set.
     */
    public function __call($method, $arguments)
    {
        $argument = $arguments[0];
        $enhancements = $this->enhancements;
        if($method == 'process_serialized')
        {
            $is_wrapper = function($e) { return $e instanceof Wrapper; };
            $wrappers = array_filter($enhancements, $is_wrapper);
            $others = array_diff_key($enhancements, $wrappers);
            if($this->wrapper_first)
                $enhancements = array_merge($wrappers, $others);
            else
                $enhancements = array_merge($others, $wrappers);
        }
        foreach($enhancements as $enhancement)
        {
            $argument = $enhancement->$method(
                $argument
            );
        }
        return $argument;
    }
}