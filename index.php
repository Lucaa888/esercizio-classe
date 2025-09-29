<?php
    $username = isset($_POST[username]) ? $_POST["username"] : "" ;

    $password = isset($_POST[password]) ? $_POST["password"] : "" ;

    $password2 = isset($_POST[password2]) ? $_POST["password2"] : "" ;

        if($password = $password2){
        echo"le password inserite sono uguali";

    }else{
        echo"errore nella sintassi" ;
    }

   






?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <label for = "username">username </label>
        <input value ="<?php echo $username?>" "text" name = "username">

        <label for = "password">password </label>
        <input value ="<?php echo $password?>" "text" name = "password">

        <label for = "password">ripeti password </label>
        <input value ="<?php echo $password2?>" "text" name = "password2">

        <button type="submit">invia</button>

    </form>
    <div>
        <p> <?php
           
        ?>
        </p>
    </div>
    
</body>
</html>