<?php
include_once "db.php";
include_once "HEADER.php";
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Katalogoa</title>
    <link rel="stylesheet" href="CSS_Erronka.css" />
    <link rel="icon" type="image/png" href="SECONDS AGO LOGO.png"/>
  </head>
  <body>
    <div class="container">
    <?php
      $stmt = $pdo->query("SELECT * FROM produktuak");//$stmt-n datu baseko kontsulta gorde
      foreach ($stmt as $row){//datu baseko kontsultatik ateratzen den lerro bakoitzaren datuak $row-en gordetzen da
        echo "<div>";//produktuaren div-a
        echo "<img src='" . "./ARGAZKIAK/" . $row["irudia"] . "'/>";//produktuaren argazkia ipintzen du baldin eta datu basean irudia zutabean eta argazkiak karpetan dauden irudien izenak berdinak diren
        echo "<h3>" . $row["izena"] . "</h3>";//Datu baseko taulako izena zutabean sartu eta idatzi
        echo "<p>" . $row["prezioa"] . "</p>";//Datu baseko taulako prezioa zutabean sartu eta idatzi
        echo "<button>Sartu saskira</button>";
        echo "</div>";//produktuaren div-a itxi
      }
    ?>
    </div>
    <?php include_once 'FOOTER.php'; ?>
  </body>
</html>
