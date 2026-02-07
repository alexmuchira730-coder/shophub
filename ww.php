<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="ww.php" method="post">
    <label for="multiplication">y:</label>
    <input type="number" name="y"><br><br>
     <label for="multiplication">x:</label>
    <input type="number" name="x"><br><br>
    <input type="submit" value="multi">
    </form>

    <?php
    /*  $y = isset($_POST["y"]) ? $_POST["y"] : null;
      $x = isset($_POST["x"]) ? $_POST["x"] : null;
      $multi = null;

      if ($x !== null && $y !== null) {
        $multi = $x * $y;
        echo $multi;
      }*/

$y=isset($_POST["y"])?$_POST["y"]:null;
$x=isset($_POST["x"])?$_POST["x"]:null;
$multi=null;

if($x !==null && $y !==null){
    $multi=$x*$y;
    echo "The multiplication of  ".$x." and   ".$y. "  is = ".$multi;
}










    ?>
</body>
</html>