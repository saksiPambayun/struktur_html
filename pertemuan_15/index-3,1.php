Variable Number of Arguments

<?php
function myFamily($lastname, ...$firstname) {
  $txt = "";
  $len = count($firstname);
  for($i = 0; $i < $len; $i++) {
    $txt = $txt."Hi, $firstname[$i] $lastname.\n";
  }
  return $txt;
}

$a = myFamily("Saksi", "Pambayun", "Christi", "Pinundi");
echo $a;
?>
