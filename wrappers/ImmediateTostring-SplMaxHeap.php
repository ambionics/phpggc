<?php

function process_object($object)
{
  if (PHP_VERSION_ID < 80500) {
    exit("(Un)Serialization of the SplMaxHeap, SplMinHeap and SplPriorityQueue classes are supported only for PHP >= 8.5");
  }
  
  $max_heap_object = new \SplMaxHeap();
  $max_heap_object->insert("");
  $max_heap_object->insert($object);
  
  return $max_heap_object;
}