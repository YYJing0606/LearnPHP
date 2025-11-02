<?php
    include("database.php");

    $username = "Spongebob";
    $password = "pineapple1";
    $hash = password_hash($password, PASSWORD_DEFAULT);

    //// declare query
    $sql = "INSERT INTO users (user, password) VALUES ('Spongebob', 'pineapple1')";

    //// declare query with placeholder, use '' for placeholder
    $sql_query = "INSERT INTO users (user, password) VALUES ('$username', '$hash')";

    try {
        mysqli_query($connection, $sql);    //// execute query, mysqli_query(connection, query)
        echo"User is now registered";
    }
    catch (mysqli_sql_exception) {
        echo"Could not register user";
    }

    //// to see data has inserted or not
    //// view PHPMyAdmin, Databases -> businessdb -> Structure -> users -> Browser

    //// ignore error, already import it from database.php
    mysqli_close($connection);              //// close database
?>