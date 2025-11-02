<?php
    /*
    session = SGB used to store information on a user
              to be used across multiple pages.
              A user is assigned a session-id
              ex. login credentials
    */

    session_start();        //// start session and allow use $_SESSION super global variable
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    This is the login page<br>
    <form action="index.php" method="post">
        username:<br>
        <input type="text" name="username"><br>
        password:<br>
        <input type="password" name="password"><br>
        <input type="submit" name="login" value="login">
    </form>
    <a href="home.php">This goes to the home page</a><br>
</body>
</html>

<?php
    //// declare session variable
    $_SESSION["food"] = "Pizza";

    echo $_SESSION["food"] . "<br>";

    echo"<br>";
    //----------------------------------------------------------------------

    if (isset($_POST["login"])) {                   //// if login button is clicked

        if (!empty($_POST["username"]) && !empty($_POST["password"])) {     //// if username and password not empty

            //// assign username and password to $_SESSION
            $_SESSION["username"] = $_POST["username"];
            $_SESSION["password"] = $_POST["password"];

            header("Location: home.php");           //// navigate to home.php page
        }
        else {
            echo"Missing username/password <br>";
        }
    }

?>