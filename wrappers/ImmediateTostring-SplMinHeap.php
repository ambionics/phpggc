<?php

function process_object($object)
{
  if (PHP_VERSION_ID < 80500) {
    exit("(Un)Serialization of the SplMaxHeap, SplMinHeap and SplPriorityQueue classes are supported only for PHP >= 8.5");
  }
  
  $min_heap_object = new \SplMinHeap();
  $min_heap_object->insert("");
  $min_heap_object->insert($object);
  
  return $min_heap_object;
}
