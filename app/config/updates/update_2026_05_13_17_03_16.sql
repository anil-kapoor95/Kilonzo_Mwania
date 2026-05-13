START TRANSACTION;

INSERT INTO `fields` VALUES (NULL, 'lblOriginalDocument', 'backend', 'Label / Original document', 'script', '2026-05-13 08:45:51');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Original document', 'script');

INSERT INTO `fields` VALUES (NULL, 'front_click_here', 'frontend', 'Label / click here', 'script', '2026-05-13 08:45:51');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'click here', 'script');

COMMIT;