<?php
  $strings = ["4999", "longestString", "23", "notLongest"]; 
  
  function getLongestString($strings) {
    $longestNum = 0;
    $longestString = "";
    
    foreach($strings as $string) {
      if(mb_strlen($string) > $longestNum) {
        $longestString = $string;
        $longestNum = mb_strlen($string);
      }
    }
    
    return $longestString;
  }
  
  echo getLongestString($strings);
?>