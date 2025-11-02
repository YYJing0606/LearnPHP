<?php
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
    This is the home page<br>
    <form action="home.php" method="post">
        <input type="submit" name="logout" value="logout">
    </form>
</body>
</html>

<?php
    //// allow retrieve value from $_SESSION where declared in index.php
    echo $_SESSION["food"] . "<br>";

    echo"<br>";
    //----------------------------------------------------------------------

    echo $_SESSION["username"] . "<br>";
    echo $_SESSION["password"] . "<br>";

    if (isset($_POST["logout"])) {          //// if logout button is clicked
        session_destroy();                  //// end and destroy session
        header("Location: index.php");      //// navigate to index.php page
    }

?>