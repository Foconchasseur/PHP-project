<!DOCTYPE html>
<html>
    <body>
        <h1>Premier test</h1>

        <?php 
            echo "<h2>Hello world</h2>";
            echo "Hello World !<br>"; 
        ?>

        <?php
            echo "Connection start";
            $servername = "localhost";
            $username = "root";
            $password = "rootpassword";
            $dbname = "mydb";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            echo "Connected successfully";
        ?>

        Test out <br>
    </body>
</html>