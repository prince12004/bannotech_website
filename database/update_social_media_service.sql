ALTER TABLE `services`
    ADD COLUMN IF NOT EXISTS `image_section_title` varchar(150) DEFAULT NULL AFTER `box2_text`;

UPDATE `counters`
SET `value` = 100, `suffix` = '%', `is_published` = 1, `status` = 1
WHERE `section` = 'progress' AND `label` = 'Client Satisfaction';

UPDATE `counters`
SET `value` = 99, `suffix` = '%', `is_published` = 1, `status` = 1
WHERE `section` = 'progress' AND `label` = 'Project Success Rate';

UPDATE `counters`
SET `value` = 100, `suffix` = '%', `is_published` = 1, `status` = 1
WHERE `section` = 'progress' AND `label` = 'On-Time Delivery';

UPDATE `counters`
SET `value` = 100, `suffix` = '%', `is_published` = 1, `status` = 1
WHERE `section` = 'progress' AND `label` = 'Client Retention Rate';

INSERT INTO `counters` (`section`, `icon`, `value`, `suffix`, `label`, `sort_order`, `is_published`, `status`)
SELECT 'progress', NULL, 100, '%', 'Client Satisfaction', 9, 1, 1
WHERE NOT EXISTS (SELECT 1 FROM `counters` WHERE `section` = 'progress' AND `label` = 'Client Satisfaction');

INSERT INTO `counters` (`section`, `icon`, `value`, `suffix`, `label`, `sort_order`, `is_published`, `status`)
SELECT 'progress', NULL, 99, '%', 'Project Success Rate', 10, 1, 1
WHERE NOT EXISTS (SELECT 1 FROM `counters` WHERE `section` = 'progress' AND `label` = 'Project Success Rate');

INSERT INTO `counters` (`section`, `icon`, `value`, `suffix`, `label`, `sort_order`, `is_published`, `status`)
SELECT 'progress', NULL, 100, '%', 'On-Time Delivery', 11, 1, 1
WHERE NOT EXISTS (SELECT 1 FROM `counters` WHERE `section` = 'progress' AND `label` = 'On-Time Delivery');

INSERT INTO `counters` (`section`, `icon`, `value`, `suffix`, `label`, `sort_order`, `is_published`, `status`)
SELECT 'progress', NULL, 100, '%', 'Client Retention Rate', 12, 1, 1
WHERE NOT EXISTS (SELECT 1 FROM `counters` WHERE `section` = 'progress' AND `label` = 'Client Retention Rate');

INSERT INTO `services`
(`title`, `slug`, `icon`, `card_icon`, `short_text`, `card_image`, `detail_image`, `intro`, `body`, `points`,
 `box1_title`, `box1_text`, `box2_title`, `box2_text`, `image_section_title`, `meta_title`, `meta_key`,
 `meta_description`, `sort_order`, `is_published`, `status`)
VALUES
('Social Media Handling & Management', 'social-media-management', 'icon-social-media-marketing', 'icon-social-media-marketing',
 'End-to-end social media management, from content planning and creative design to scheduling, audience engagement, and brand growth.',
 'assets/images/resources/why-choose-one-img-1.jpg', 'assets/images/resources/why-choose-one-img-1.jpg',
 'We provide end-to-end social media management services, including content planning, creative design, post scheduling, audience engagement, and brand growth across social media platforms.',
 'We build a consistent social media presence by aligning content and publishing with your brand voice. Our team coordinates creative development, schedules posts, and supports audience engagement across your social platforms.',
 'Content planning
Creative design
Post scheduling
Audience engagement
Brand growth across social media platforms',
 'Content Planning & Creative Design',
 'Create platform-ready content that reflects your brand voice and supports your communication goals.',
 'Scheduling & Audience Engagement',
 'Plan consistent publishing and engage with your audience across the social platforms you use.',
 'Social Media Management & Creative Work',
 'Social Media Management | Banno Technologies',
 'social media management, social media handling, content planning, creative design, audience engagement',
 'End-to-end social media management, including content planning, creative design, post scheduling, and audience engagement.',
 7, 1, 1)
ON DUPLICATE KEY UPDATE
    `title` = VALUES(`title`),
    `icon` = VALUES(`icon`),
    `card_icon` = VALUES(`card_icon`),
    `short_text` = VALUES(`short_text`),
    `card_image` = VALUES(`card_image`),
    `detail_image` = VALUES(`detail_image`),
    `intro` = VALUES(`intro`),
    `body` = VALUES(`body`),
    `points` = VALUES(`points`),
    `box1_title` = VALUES(`box1_title`),
    `box1_text` = VALUES(`box1_text`),
    `box2_title` = VALUES(`box2_title`),
    `box2_text` = VALUES(`box2_text`),
    `image_section_title` = VALUES(`image_section_title`),
    `meta_title` = VALUES(`meta_title`),
    `meta_key` = VALUES(`meta_key`),
    `meta_description` = VALUES(`meta_description`),
    `sort_order` = VALUES(`sort_order`),
    `is_published` = VALUES(`is_published`),
    `status` = VALUES(`status`);
