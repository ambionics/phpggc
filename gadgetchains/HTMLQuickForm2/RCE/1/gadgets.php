<?php

class HTML_QuickForm2_Element_InputSubmit
{
    // The name and the id are rendered with the value.
    protected $attributes = ['name' => 'x', 'id' => 'x'];
    protected $container = null;
    protected $filters;
    protected $submitValue;
    // A frozen and persistent element renders its value, which goes through the filters.
    protected $frozen = true;
    protected $persistent = true;

    public function __construct($function, $parameter)
    {
        // applyFilter() calls the filter with the value, followed by the options.
        $this->filters = [[$function, []]];
        $this->submitValue = $parameter;
    }
}
