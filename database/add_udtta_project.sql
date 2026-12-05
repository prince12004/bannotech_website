INSERT INTO `categories` (`type`, `name`, `slug`, `sort_order`, `is_published`, `status`)
VALUES ('project', 'Sports & Recreation', 'sports-recreation', 8, 1, 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `sort_order` = VALUES(`sort_order`), `is_published` = 1, `status` = 1;

UPDATE `projects`
SET `title` = 'UDTTA',
    `description` = 'Official website for the Udupi District Table Tennis Association, promoting excellence in table tennis through competitive events, training, and community initiatives.',
    `details` = 'Built a modern association website for UDTTA to present the organization, table tennis activities, competitive events, training opportunities, and community news. The platform provides clear public information and a straightforward way for players and supporters to engage with the association.',
    `project_type` = 'Web',
    `category_id` = (SELECT `id` FROM `categories` WHERE `type` = 'project' AND `slug` = 'sports-recreation'),
    `technologies` = 'Website Development, Events, Sports Community',
    `client_name` = 'Udupi District Table Tennis Association',
    `website_url` = 'https://www.udtta.org/',
    `app_url` = NULL,
    `image` = 'uploads/project/live-udtta-screenshot.png',
    `status` = 1,
    `sort_order` = 4,
    `show_on_home` = 1,
    `is_published` = 1
WHERE `title` = 'UDTTA' OR `website_url` = 'https://www.udtta.org/';

INSERT INTO `projects`
(title, description, details, project_type, category_id, technologies, client_name, website_url, app_url, image, status, created_at, sort_order, show_on_home, is_published)
SELECT 'UDTTA',
       'Official website for the Udupi District Table Tennis Association, promoting excellence in table tennis through competitive events, training, and community initiatives.',
       'Built a modern association website for UDTTA to present the organization, table tennis activities, competitive events, training opportunities, and community news. The platform provides clear public information and a straightforward way for players and supporters to engage with the association.',
       'Web', (SELECT `id` FROM `categories` WHERE `type` = 'project' AND `slug` = 'sports-recreation'), 'Website Development, Events, Sports Community',
       'Udupi District Table Tennis Association', 'https://www.udtta.org/', NULL,
       'uploads/project/live-udtta-screenshot.png', 1, NOW(), 4, 1, 1
WHERE NOT EXISTS (SELECT 1 FROM `projects` WHERE `title` = 'UDTTA' OR `website_url` = 'https://www.udtta.org/');
