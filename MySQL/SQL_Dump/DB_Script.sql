DELIMITER $$
USE `TraductionDB`$$
CREATE PROCEDURE new_trad
(IN p_text VARCHAR(255), IN p_language VARCHAR(3), IN p_spellID INT, IN p_type VARCHAR(20))
BEGIN

INSERT INTO Association (Text, Language, SpellID)
VALUES (p_text, p_language, p_spellID);

SET @new_id = @@IDENTITY ;
IF p_type = "Name" THEN
    SET @x = 1;
ELSE
    SET @x = 2;
END IF;
SET @x=3;
END$$
DELIMITER ;