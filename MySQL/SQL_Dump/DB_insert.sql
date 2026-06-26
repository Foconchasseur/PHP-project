USE TraductionDB;

INSERT IGNORE INTO SpellTable (IDSpell, SpellName, SpellDesc)
VALUES (1, "Pyroblast", "Convoque a enormouse fireball to inflict fire damage to every entity nearby");

INSERT IGNORE INTO SpellTable (IDSpell, SpellName, SpellDesc)
VALUES (2, "Frostbolt", "Launch a frost projecticle that inflict frost damage and slow the enemy");

INSERT IGNORE INTO Association (idAssociation, SpellID, Text, Categorie, Language, Validate, Redo)
VALUES (1, 1, "Invoque une énorme boule de feu qui inflige des dégâts de Feu à toutes les entitées proches", "Description" ,"FR", FALSE, FALSE);

INSERT IGNORE INTO Association (idAssociation, SpellID, Text, Categorie, Language, Validate, Redo)
VALUES (2, 1, "Explosion pyrotechnique", "Name", "FR", TRUE, FALSE);

INSERT IGNORE INTO Association (idAssociation, SpellID, Text, Categorie, Language, Validate, Redo)
VALUES (3, 2, "Lancia de Givra", "Name", "ES", FALSE, TRUE);