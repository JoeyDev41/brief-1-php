<?php
session_start();

$nom = "";
$email = "";
$message ="";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    

    $nom_post = str_replace(" ", "",$_POST["name"]);
    $email_email = str_replace(" ", "", $_POST["email"]);
    $message = $_POST["message"];

    
    if (!empty($nom_post) && strlen($nom_post) <= 50) {
        $nom = $nom_post;
    } else{
        echo "Nom manquant ou trop long";
    }
    if (!empty($email_email) && filter_var($email_email, FILTER_VALIDATE_EMAIL)) {
        $email = $email_email;
    } else {
        echo "email manquant";
    }
     if (!empty($message) && strlen($message) <= 999) {
    } else{
        echo "message manquant ou trop long";
    }

    $_SESSION["message"] = "Votre message à bien été envoyé";
    
    $contenu = "Nom: $nom | Email: $email | Message: $message\n";
    file_put_contents("messages.txt", $contenu, FILE_APPEND);
}
   

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brief 1 php</title>
</head>
<body>

<?php
if(isset($_SESSION["message"])){
  echo htmlspecialchars($_SESSION["message"]);  

  unset($_SESSION["message"]);

}

?>

    

    <form action="form.php" method="post">
        <label for="name"> Name:
            <input type="text" id="name" name="name" placeholder="rentrer votre nom ">
        </label>
        <label for="email"> E-mail:
            <input type="email" id="email" name="email" placeholder="rentrer votre email">
        </label>
        <label for="message"> Message:
            <textarea  id="message" name="message" placeholder="..."></textarea>
        </label>
        <button type="submit">Envoyer</button>
    </form>
    
    


</body>
</html>