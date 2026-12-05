INSERT INTO `categories` (`type`, `name`, `slug`, `sort_order`, `is_published`, `status`)
VALUES ('project', 'Services', 'services', 9, 1, 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `sort_order` = VALUES(`sort_order`), `is_published` = 1, `status` = 1;

UPDATE `projects`
SET `category_id` = (SELECT `id` FROM `categories` WHERE `type` = 'project' AND `slug` = 'services')
WHERE `title` = 'The Social Fixer';
