DELIMITER $$
USE `TraductionDB`$$
CREATE PROCEDURE new_trad
(IN p_text VARCHAR(255), IN p_language VARCHAR(3), IN p_spellID INT, IN p_type VARCHAR(20))
BEGIN

INSERT INTO TraductionTable (SpellID, Text, Categorie, Language)
VALUES (p_spellID, p_text, p_language, p_type);

SET @new_id = @@IDENTITY ;
END$$
DELIMITER ;