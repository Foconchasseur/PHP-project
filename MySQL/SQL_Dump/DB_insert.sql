USE TraductionDB;

INSERT IGNORE INTO SpellTable (SpellName, SpellDesc)
VALUES ("Pyroblast", "Convoque a enormouse fireball to inflict Fire damage to every entity nearby");

INSERT IGNORE INTO SpellTable (SpellName, SpellDesc)
VALUES ("Frostbolt", "Launch a frost projecticle that inflict Frost damage and slow the enemy");

INSERT IGNORE INTO SpellTable (SpellName, SpellDesc)
VALUES ("Arcanes Explosion", "Create a explosion of Arcane damage around the caster");

INSERT IGNORE INTO SpellTable (SpellName, SpellDesc)
VALUES ("Blink", "Teleport the caster 10 yard forward");

INSERT IGNORE INTO TraductionTable (SpellID, Text, Categorie, Language, Validate, Redo)
VALUES (1, "Invoque une énorme boule de feu qui inflige des dégâts de Feu à toutes les entitées proches", "Description" ,"FR", FALSE, FALSE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, Categorie, Language, Validate, Redo)
VALUES (1, "Explosion pyrotechnique", "Name", "FR", TRUE, FALSE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, Categorie, Language, Validate, Redo)
VALUES (2, "Lancia de Givra", "Name", "ES", FALSE, FALSE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, Categorie, Language, Validate, Redo)
VALUES (2, "Lance de Givre", "Name", "FR", FALSE, FALSE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, Categorie, Language, Validate, Redo)
VALUES (2, "BLABLA", "Description" ,"FR", FALSE, TRUE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, Categorie, Language, Validate, Redo)
VALUES (3, "Explosion des Arcanes", "Name", "FR", TRUE, FALSE);