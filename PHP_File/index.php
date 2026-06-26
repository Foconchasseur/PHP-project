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
            $query = "SELECT * FROM SpellTable WHERE IDSpell IN 
                    (SELECT SpellID FROM Association WHERE Language = 'FR' AND IDAssociation NOT IN 
                        (SELECT A1.IDAssociation FROM Association as A1 JOIN Association as A2 ON A1.SpellID=A2.SpellID 
                        WHERE A1.Language=A2.Language AND A1.Categorie != A2.Categorie ))
                    UNION
                    SELECT * FROM SpellTable WHERE IDSpell IN 
                    (SELECT SpellID FROM Association WHERE Language = 'FR' AND Association.Redo = TRUE);";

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

            // Execute the SQL query
            $result = $conn->query($query);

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