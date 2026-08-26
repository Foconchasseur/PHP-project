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
                $lang = "FR";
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
                    $i = -1;
                    $currentSpellID = null;
                    // Output data of each row
                    while($row = $result->fetch_assoc()) {
                        // Nouveau spell
                        if ($currentSpellID !== $row["IDSpell"]) {
                            $i++;
                            $currentSpellID = $row["IDSpell"];
                            $result_array[$i] = [
                                "IDSpell" => $row["IDSpell"],
                                "Original" => [
                                    "Name" => $row["SpellName"],
                                    "Description" => $row["SpellDesc"],
                                ],
                                "Traductions" => []
                            ];
                            
                        }
                        // Ajouter la catégorie, même si elle n'a pas encore de traduction
                        $result_array[$i]["Traductions"][$row["Categorie"]] = [
                            "Text" => $row["Text"],
                                "Validate" => $row["Validate"],
                                "Redo" => $row["Redo"]
                            ];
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
                    ORDER BY s.IDSpell ASC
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
            $ToDo_Spell = $trads[array_rand($trads)];
            var_dump($ToDo_Spell);
            $nomAnglais = $ToDo_Spell["Original"]["Name"];
            $descriptionAnglais = $ToDo_Spell["Original"]["Description"];
            if (isset($ToDo_Spell["Traductions"]["Name"])){
                $nomTraduit = $ToDo_Spell["Traductions"]["Name"]["Text"];
            }
            else{
                $nomTraduit = "Pas de traduction disponible";
            }
            if (isset($ToDo_Spell["Traductions"]["Description"])){
                $descriptionTraduit = $ToDo_Spell["Traductions"]["Description"]["Text"];
            }
            else{
                $descriptionTraduit = "Pas de traduction disponible";
            }
            $texteATraduire = "TexteATraduire";
            $spellID = $ToDo_Spell["IDSpell"];
            $category;
            $category_inversion_table = ["Name" => "Description", "Description" => "Name"];
            $redoing = false;

            foreach ($ToDo_Spell["Traductions"] as $index => $elt) {
                echo "<br>";    
                echo "$index : ";
                var_dump($elt);
                echo "<br>";
                if($elt["Redo"]==TRUE || !isset($elt["Text"])){
                    echo "Trad à faire";
                    $category = $index;
                    echo $index;
                }
            }

            $texteATraduire = $ToDo_Spell["Original"][$category];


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

                $sql = "INSERT INTO TraductionTable (SpellID, Text, CategorieID, Language, Validate, Redo)
                    SELECT ?, ?, IDCategorie, ?, FALSE, FALSE
                    FROM CategorieTable
                    WHERE NomCategorie = ?
                    ON DUPLICATE KEY UPDATE
                        Text = VALUES(Text),
                        Validate = FALSE,
                        Redo = FALSE";
                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "isss",
                    $spellID,
                    $traduction,
                    $language,
                    $category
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