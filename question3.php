<?php
  $foo = [2, 5, 9, 13, 16, 19, 20, 21];
  $bar = [1, 5, 7, 8, 12, 22, 29];
  
  function getLeastKNumber($foo, $bar, $k) {
     $merged = array_merge($foo, $bar);
     
     sort($merged);
     
     return array_slice($merged, 0, $k);
  }
  
  print_r(getLeastKNumber($foo, $bar, 4));
  print_r(getLeastKNumber($foo, $bar, 6));
  print_r(getLeastKNumber($foo, $bar, 7));
?>