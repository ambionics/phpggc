<?php

function process_object($object)
{
  if (PHP_VERSION_ID < 80500) {
    exit("(Un)Serialization of the SplMaxHeap, SplMinHeap and SplPriorityQueue classes are supported only for PHP >= 8.5");
  }
  
  $pq_object = new \SplPriorityQueue();
  $pq_object->insert(null, "");
  $pq_object->insert(null, $object);
  
  return $pq_object;
}