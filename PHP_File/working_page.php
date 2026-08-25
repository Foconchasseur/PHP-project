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

            function result_treatment($result) {
                if ($result->num_rows > 0) {
                    $conn = connection();
                    $result_array = [];
                    $i = 0;
                    $currentSpellID = null;
                    // Output data of each row
                    while($row = $result->fetch_assoc()) {
                        echo "SpellName: " . $row["SpellName"]. "<br>";
                        echo "SpellDesc: " . $row["SpellDesc"]. "<br>";
                        // Nouveau spell
                        if ($currentSpellID !== $row["IDSpell"]) {
                            $currentSpellID = $row["IDSpell"];
                            $result_array[$i] = [
                                "IDSpell" => $row["IDSpell"],
                                "SpellName" => $row["SpellName"],
                                "SpellDesc" => $row["SpellDesc"],
                                "Traductions" => []
                            ];
                            $i++;
                        }
                        // Ajouter la catégorie, même si elle n'a pas encore de traduction
                        $result_array[$i]["Traductions"][$row["Categorie"]] = [
                            "Text" => $row["Text"],
                            "Validate" => $row["Validate"],
                            "Redo" => $row["Redo"]
                        ];
                        // Une traduction existe
                        if ($row["IDTraduction"] !== null) {

                            $result_array[$i - 1]["Traductions"][$row["Categorie"]] = [
                                "Text" => $row["Text"],
                                "Validate" => $row["Validate"],
                                "Redo" => $row["Redo"]
                            ];
                        }
                    }
                    $conn->close();
                    return $result_array;
                } else {
                    echo "0 results";
                    return Null;
                }
                
            }

            function get_traduction(){
                $lang = get_lang();                
                $sql = "SELECT s.IDSpell, s.SpellName, s.SpellDesc, t.IDTraduction, t.Text, c.NomCategorie AS Categorie, t.Language, t.Validate, t.Redo
                    FROM SpellTable AS s
                    CROSS JOIN CategorieTable AS c
                    LEFT JOIN TraductionTable AS t
                        ON t.SpellID = s.IDSpell
                        AND t.CategorieID = c.IDCategorie
                        AND t.Language = ?
                    WHERE
                        EXISTS (
                            SELECT 1
                            FROM TraductionTable AS t
                            WHERE t.SpellID = s.IDSpell
                            AND t.Language = ?
                            AND t.Redo = TRUE
                        )
                        OR
                        EXISTS (
                            SELECT 1
                            FROM CategorieTable AS c
                            WHERE NOT EXISTS (
                                SELECT 1
                                FROM TraductionTable AS t
                                WHERE t.SpellID = s.IDSpell
                                AND t.Language = ?
                                AND t.CategorieID = c.IDCategorie
                            )
                        )
                ";
                $conn = connection();

                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sss", $lang, $lang, $lang);
                $stmt->execute();

                $result = $stmt->get_result();

                // Process the result set
                $result_array = result_treatment($result);

                $conn->close();
                return $result_array;
            }

        ?>


        <?php 
            echo "<h2>Hello world</h2>";
            echo "Hello World !<br>"; 
            $random = rand(0,100);
            echo "randome=$random <br><br>";
        ?>


        <?php
            $trads = get_traduction();
            $ToDo_Traduction = $trads[array_rand($trads)];
            $nomAnglais = $ToDo_Traduction["SpellName"];
            $descriptionAnglais = $ToDo_Traduction["SpellDesc"];
            $nomTraduit = "";
            $descriptionTraduit = "";
            $texteATraduire = "TexteATraduire";
            $spellID = $ToDo_Traduction["IDSpell"];
            $category;
            $category_inversion_table = ["Name" => "Description", "Description" => "Name"];
            $redoing = false;

            echo "Info1 = ".$ToDo_Traduction["Information 1"]["Text"]." <br>";
            echo "Info2 = ".$ToDo_Traduction["Information 2"]["Text"]." <br>";

            #Getting existing category and identifying cases
            if (isset($ToDo_Traduction["Information 1"])) {
                if (isset($ToDo_Traduction["Information 2"])) {
                    #We are redoing a existing trad
                    $redoing = true;
                    
                    #Reordering Information to ease future treatment
                    if ($ToDo_Traduction["Information 1"]["Categorie"] != "Name") {
                        $saving = $ToDo_Traduction["Information 1"];
                        $ToDo_Traduction["Information 1"] = $ToDo_Traduction["Information 2"];
                        $ToDo_Traduction["Information 2"] = $saving;
                        echo "Exchange";
                    }
                    if($ToDo_Traduction["Information 1"]["Redo"] == "1") {
                        $category = "Name";
                    }
                    else {
                        $category = "Description";
                    } 
                }
                else {
                    $category = $category_inversion_table[$ToDo_Traduction["Information 1"]["Categorie"]];
                }
            }
            else { #Defining category if none exist
                $category = ["Name","Description"][rand(0,1)];
            }
            echo "Category = $category <br>";


            #In the case of redoing a traduction
            if ($redoing) {
                $nomAnglais = $ToDo_Traduction["SpellName"];
                $descriptionAnglais = $ToDo_Traduction["SpellDesc"];
                $nomTraduit = $ToDo_Traduction["Information 1"]["Text"];
                $descriptionTraduit = $ToDo_Traduction["Information 2"]["Text"];

                echo "Def";

                if ($ToDo_Traduction["Information 1"]["Redo"] == "True") {
                    $texteATraduire = $ToDo_Traduction["SpellName"];
                }
                else {
                    $texteATraduire = $ToDo_Traduction["SpellDesc"];
                }
            }
            else {
                $nomAnglais = $ToDo_Traduction["SpellName"];
                $descriptionAnglais = $ToDo_Traduction["SpellDesc"];
                if ($ToDo_Traduction["Information 1"]["Categorie"] == "Name"){
                    echo "Prout";
                    $nomTraduit = $ToDo_Traduction["Information 1"]["Text"];
                }
                if ($ToDo_Traduction["Information 1"]["Categorie"] == "Description"){
                    $descriptionTraduit = $ToDo_Traduction["Information 1"]["Text"];
                }

                if($category == "Name"){
                    $texteATraduire = $ToDo_Traduction["SpellName"];
                }
                else{
                    $texteATraduire = $ToDo_Traduction["SpellDesc"];
                }

            }


        ?>

        <form method='post'>

            <fieldset class='info'>
                <legend>Information</legend>

                <div class='ligne'>
                    <div class='champ'>
                        <label>Nom anglais</label>
                        <div class="lecture"><?= htmlspecialchars("$nomAnglais") ?></div>
                    </div>

                    <div class='champ'>
                        <label>Description anglais</label>
                        <div class="lecture"><?= htmlspecialchars("$descriptionAnglais") ?></div>
                    </div>

                    <div class='champ'>
                        <label>Nom traduit</label>
                        <div class="lecture"><?= htmlspecialchars("$nomTraduit") ?></div>
                    </div>

                    <div class='champ'>
                        <label>Description traduit</label>
                        <div class="lecture"><?= htmlspecialchars("$descriptionTraduit") ?></div>
                    </div>
                </div>

            </fieldset>

            <div class='zone-texte'>

                <div class='champ'>
                    <label>Texte à traduire</label>
                    <div class="lecture grand">
                        <?= nl2br(htmlspecialchars("$texteATraduire")) ?>
                    </div>
                </div>

                <div class='champ'>
                    <label>Traduction</label>
                    <textarea id="traduction" name="traduction" placeholder="Écrivez la traduction ici..." required></textarea>
                </div>
                <input type="hidden" name="spellID" value="<?= $spellID ?>">
                <input type="hidden" name="category" value="<?= $category ?>">
                <input type="hidden" name="language" value="<?= get_arg()[5] ?>">

            </div>

            <button type='submit'>Submit</button>
        </form>";

        <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST'){
                $traductionInput = trim($_POST['traduction'] ?? '');
                if ($traductionInput === '') {
                    // Erreur
                    exit("Le nom est obligatoire.");
                }
                $conn = connection();
                $spellID = $_POST['spellID'];
                $category = $_POST['category'];
                $traduction = $_POST['traduction'];
                $language = trim($_POST['language'] ?? '');
                $language = trim($language, "'");
                echo $language;
                var_dump($language);

                $sql = "INSERT INTO TraductionTable (SpellID, Text, Categorie, Language, Validate, Redo) 
                VALUES (?, ?, ?, ?, FALSE, FALSE) 
                ON DUPLICATE KEY UPDATE
                    Text = VALUES(Text),
                    Validate = FALSE,
                    Redo = FALSE;";
                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "isss",
                    $spellID,
                    $traduction,
                    $category,
                    $language
                );

                $stmt->execute();

                // Redirection après le POST pour éviter d'avoir des insertions à chaque chargement
                header("Location: working_page.php");
                exit;
                 
            }
        ?>
        

        Test out <br>
    </body>
</html>