<?php
  
  function recursiveSumAll($num) {
      $totalSum = 0;
      for ($i = 1; $i <= $num; $i++) {
          $totalSum += $i;
      }
      
      return $totalSum;
  }
  
  echo recursiveSumAll(5);
  echo "\n";
  echo recursiveSumAll(9);
?>