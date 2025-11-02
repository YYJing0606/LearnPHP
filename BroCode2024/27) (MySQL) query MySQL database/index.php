<?php
    include("database.php");

    $sql = "SELECT * FROM users WHERE user = 'Spongebob'";
    $result = mysqli_query($connection, $sql);  //// mysqli_query() return object that include associative array

    //// Retrieve one row result case, comment it and try below case
    if (mysqli_num_rows($result) > 0) {         //// mysqli_num_rows() return how many rows of result
        $row = mysqli_fetch_assoc($result);     //// return next available row within the object
        echo $row["id"] . "<br>";
        echo $row["user"] . "<br>";
        echo $row["reg_date"] . "<br>";
    }
    else {
        echo"No user found <br>";
    }

    //// Retrieve more rows result case, comment it and try above case
    /*
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo $row["id"] . "<br>";
            echo $row["user"] . "<br>";
            echo $row["reg_date"] . "<br>";
        }
    }
    else {
        echo"No user found <br>";
    }
    */
    
    mysqli_close($connection);
?>