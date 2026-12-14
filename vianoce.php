<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
<?php
  /*

       *
      ***
     *****
    *******
   *********
      ***
      ***
  */
  $vyska = 5;

  // Výška stromu
  for($i = 0; $i <= $vyska; $i++){
      // Medzera
      for($j = 0; $j < $vyska - $i; $j++){
        echo "&nbsp&nbsp";
      }

      // Hviezdičky
      for($k = 0; $k < (2 * $i) - 1; $k++){
        echo "*";
      }
    
      echo "<br>";
  }

    
  ?>
</body>
</html>