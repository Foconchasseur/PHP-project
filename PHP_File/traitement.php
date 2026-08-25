<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Premier test</h1>

        <?php
            function get_arg() {
                $servername = "MSQL_db";
                $username = "user";
                $password = "password";
                $dbname = "TraductionDB";
                $dbport = "3306";
                $lang = " 'FR' ";
                return [$servername, $username, $password, $dbname, $dbport, $lang];
            }

            function get_lang() {
                return get_arg()[5];
            }

            function connection(){
                $arg = get_arg();
                // Create connection
                $conn = new mysqli($arg[0], $arg[1], $arg[2], $arg[3], $arg[4], $arg[5]);
                $conn->set_charset('utf8mb4');
                printf("Success... %s <br>", $conn->host_info);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }
                echo "Connected successfully <br>";
                return $conn;
            }
        ?>

        <?php
            

            

        ?>
    </body>
</html>