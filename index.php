<?php 

$peliculas = ["titanic",
"sin limites",
"shrek",
"megamente",
"spider-man"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

<h1> cartelera de Cine<h1>
<ul> 
<?php

foreach ($peliculas as $peliculas){ 
echo "<li> $peliculas </li>";
}

?>
</ul>

</body>
</html>