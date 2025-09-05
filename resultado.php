<?php
$nota1 = $_post{'nota1'];
$nota2 = $_post{'nota2'};
$nota3 = $_post{'nota3'};

$media = ($notal + $nota2 + $nota3) / 3;

echo "<h2>media final: " . number_format($media, 2) . "</h2>";

if ($media >= 7) {
   echo "<p style='green;'>situação : Aprovado</p>";

}elseif ($media >= 5) {
   echo "<p style='color:orange;'>Situação : Recuperação</p>";
} else {
  echo "<p style='color:red;'>Situação: Reprovado</p>";
}
?>

