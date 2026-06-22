<!DOCTYPE html>
<html>
    <body>
        <h1>Premier test</h1>

        <?php 
            echo "<h2>Hello world</h2>";
            echo "Hello World !<br>"; 
            $random = rand(0,100);
            echo "randome=$random <br><br>";
        ?>

        <?php
            echo "Connection start <br>";
            $servername = "MSQL_db";
            $username = "user";
            $password = "password";
            $dbname = "TraductionDB";
            $dbport = "3306";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname, $dbport);
            $conn->set_charset('utf8mb4');
            printf("Success... %s <br>", $conn->host_info);

            // Check connection
            if ($conn->connect_error) {
                echo "Test 2";
                die("Connection failed: " . $conn->connect_error);
            }
            echo "Connected successfully <br>";

            $sql = "SELECT SpellName FROM SpellTable";
            // Execute the SQL query
            $result = $conn->query($sql);

            // Process the result set
            if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
                echo "SpellName: " . $row["SpellName"]. "<br>";
            }
            } else {
            echo "0 results";
            }

            $conn->close();
        ?>

        Test out <br>
    </body>
</html>