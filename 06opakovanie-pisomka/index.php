<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <?php
  // uvod, premenne, podmienky, cykly, polia

  // ÚLOHA 1
  /*
  Vytvorte cyklus od 50 do -20
  a vypíšte všetky čísla v postupnosti 0,5
  Výsledok: 50, 49,5, 49, 48,5 ... -19,5, -20
  
  
  echo "Výsledok: 50";
  for($i = 50; $i >= -20; $i = $i - 0.5){
    echo $i . " ";
  }
    */

  // ÚLOHA 2
  /*
  Pole [4, 23, 56, 23, 5, 66, 12, 2]
  V cykle prejdite všetky prvky poľa a sčítajte
  všetky párne čísla a nepárne čísla zvlášť.
  Výsledok: 
  Súčet párnych: 4 + 56 + 66 + 12 + 2 = 140
  Súčet nepárnych: 23 + 23 + 5 = 51
  */

  $pole = array(4, 23, 56, 23, 5, 66, 12, 2);
  $sucetParnych = 0;
  $sucetNeparnych = 0;
  for($i = 0; $i <= 7; $i++){
    if($pole[$i] % 2 == 0){
      if($pole[$i] != $pole[7]){
        echo $pole[$i] . "+";
      }else{
        echo $pole[$i];
      }
      $sucetParnych = $sucetParnych + $pole[$i];
    }else{
       $sucetNeparnych = $sucetNeparnych + $pole[$i];
    }
  }

  // ÚLOHA 3
  /*
  V cykle načítajte 10 náhodných čísel 
  v rozsahu od 0 do 1. 
  Pokiaľ je hodnota 0, vypíšte výsledok ako červenú bodku
  Pokiaľ je hodnota 1, vypíšte výsledok ako zelenú bodku
  Napr. vygenerované [0,1,1,0,1,0,1,0,0,0] 
  Výsledok: [•(R), •(G),•(G), •(R), ...]
  */
  $cisla = [];
  $znak = "•";

  for($i = 0; $i < 10; $i++){
    $cisla[] = rand(0, 1);
    if($cisla[$i] == 0){
      echo "<span style='color:red'>•</span>";
    }else{
      echo "<span style='color:green'>•</span>";
    }
  }






  // ÚLOHA 4 (Trošku hard)
  /*
  Načítajte 4 čísla do poľa o 0 do 10. 
  Načítajte číslo premennej target (súčet možných čísel v poli)
  Vo výstupe by ste mali nájsť tú Nticu čísel, 
  ktorá vám tvorí hodnotu premennej target.

  Vstup: nums = [2,7,11,15], target = 9
  Výstup: [0,1]

  Vstup: nums = [3,2,4], target = 6
  Výstup: [1,2]
  */


  // Úloha 1 PÍSOMKA 
  echo "<h2>Písomka</h2></br>";

  // Úloha 2 PÍSOMKA 
  $body = rand(0,100);

  if($body <= 100 && $body > 90){
    echo "1";
  }else if($body < 99 && $body > 80){
    echo "2";
  }
  echo "</br>";

  // Úloha 3 PÍSOMKA 
  $sucet = 0;
  for($i = 1; $i <= 40; $i++){
    if($i % 4 == 0){
      $sucet += $i;
    }  
  }
  echo $sucet;
  echo "</br>";

  // Úloha 4 PÍSOMKA
  for($j = 50; $j > -10; $j = $j - 5){
    if($j != -10){
      echo $j . ",";
    }else{
      echo $j;
    }
  }
  echo "</br>";

  // Úloha 5 BONUS
  echo "Úloha 5 BONUS: ";
  $pole = array(5, 1, 8, 3, 12);
  $target = 11;

  for($x = 0; $x <= 4; $x++){
    for($y = 0; $y <= 4; $y++){
      if($pole[$x] + $pole[$y] == $target){
        echo $x . " " . $y . " ";
      }
    }
  }
  
  ?>
  <span style="color:red"></span>
</body>
</html>