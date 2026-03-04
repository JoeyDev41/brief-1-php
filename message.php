

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>message_récupèré</title>
</head>
<body>


 <?php
$lignes = file("messages.txt");

   foreach($lignes as $key => $valeur){
    echo
    "Valeur du contenue "
   .$valeur . "<br>";
}
echo "<br> <br> ";
?>

</body>
</html>