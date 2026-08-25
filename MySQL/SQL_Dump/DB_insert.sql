USE TraductionDB;

INSERT IGNORE INTO SpellTable (SpellName, SpellDesc)
VALUES ("Pyroblast", "Convoque a enormouse fireball to inflict Fire damage to every entity nearby");

INSERT IGNORE INTO SpellTable (SpellName, SpellDesc)
VALUES ("Frostbolt", "Launch a frost projecticle that inflict Frost damage and slow the enemy");

INSERT IGNORE INTO SpellTable (SpellName, SpellDesc)
VALUES ("Arcanes Explosion", "Create a explosion of Arcane damage around the caster");

INSERT IGNORE INTO SpellTable (SpellName, SpellDesc)
VALUES ("Blink", "Teleport the caster 10 yard forward");

INSERT IGNORE INTO CategorieTable (NomCategorie)
VALUES ("Name");

INSERT IGNORE INTO CategorieTable (NomCategorie)
VALUES ("Description");

INSERT IGNORE INTO TraductionTable (SpellID, Text, CategorieID, Language, Validate, Redo)
VALUES (1, "Invoque une énorme boule de feu qui inflige des dégâts de Feu à toutes les entitées proches", 2 ,"FR", FALSE, FALSE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, CategorieID, Language, Validate, Redo)
VALUES (1, "Explosion pyrotechnique", 1, "FR", TRUE, FALSE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, CategorieID, Language, Validate, Redo)
VALUES (2, "Lancia de Givra", 1, "ES", FALSE, FALSE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, CategorieID, Language, Validate, Redo)
VALUES (2, "Lance de Givre", 1, "FR", FALSE, FALSE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, CategorieID, Language, Validate, Redo)
VALUES (2, "BLABLA", 2 ,"FR", FALSE, TRUE);

INSERT IGNORE INTO TraductionTable (SpellID, Text, CategorieID, Language, Validate, Redo)
VALUES (3, "Explosion des Arcanes", 1, "FR", TRUE, FALSE);