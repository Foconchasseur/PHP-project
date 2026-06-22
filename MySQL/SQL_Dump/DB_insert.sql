USE TraductionDB;

INSERT IGNORE INTO SpellTable (IDSpell, SpellName, SpellDesc, IDSpellNameFR, IDSpellDescFR)
VALUES (1, "Pyroblast", "Convoque a enormouse fireball to inflict fire damage to every entity nearby", 2, 1);

INSERT IGNORE INTO SpellTable (IDSpell, SpellName, SpellDesc, IDSpellNameES)
VALUES (2, "Frostbolt", "Launch a frost projecticle that inflict frost damage and slow the enemy", 3);

INSERT IGNORE INTO TexteTraduit (idTexteTraduit, Text, Language, Validate, ToRedo, SpellID)
VALUES (1, "Invoque une énorme boule de feu qui inflige des dégâts de Feu à toutes les entitées proches", "FR", FALSE, FALSE, 1);

INSERT IGNORE INTO TexteTraduit (idTexteTraduit, Text, Language, Validate, ToRedo, SpellID)
VALUES (2, "Explosion pyrotechnique", "FR", TRUE, FALSE, 1);

INSERT IGNORE INTO TexteTraduit (idTexteTraduit, Text, Language, Validate, ToRedo, SpellID)
VALUES (3, "Lancia de Givra", "ES", FALSE, TRUE, 2);