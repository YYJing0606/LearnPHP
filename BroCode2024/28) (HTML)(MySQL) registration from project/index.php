<?php
    //// registration form project

    //// import database.php
    include("database.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
        <h2>Welcome to Fakebook!</h2>
        username:<br>
        <input type="text" name="username"><br>
        password:<br>
        <input type="password" name="password"><br>
        <input type="submit" name="submit" value="register">
    </form>
</body>
</html>

<?php
    //// if has form submit and request method is post
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        //// strip certain characters of user input
        $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);
    
        //// check input has empty or not
        if (empty($username)) {
            echo"Please enter a username";
        }
        elseif (empty($password)) {
            echo"Please enter a password";
        }
        else {
            //// hash password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            //// declare insert query with placeholder
            $sql = "INSERT INTO users (user, password) VALUES ('$username', '$hash')";
            
            //// execute query and use try n catch block to catch exception
            try {
                mysqli_query($connection, $sql);
                echo"You are now registered!";
            }
            catch (mysqli_sql_exception) {      //// if exception, just copy from "Fatal error: Uncaught mysqli_sql_exception:" in browser and paste
                echo"That username is taken";
            }
        }
    }

    //// close database
    mysqli_close($connection);
?>