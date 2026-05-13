START TRANSACTION;

INSERT INTO `fields` VALUES (NULL, 'lblPublicationTitle', 'backend', 'Label / Publication Title', 'script', '2026-03-12 08:45:51');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Publication Title', 'script');


COMMIT;