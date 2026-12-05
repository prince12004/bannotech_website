-- Remove confirmed test/dummy records.
DELETE FROM `blog_comments` WHERE `message` IN ('tes', 'test', 'yes') OR `name` = 'Sumit Gupta';
DELETE FROM `bloglist`
WHERE `status` = 0
   OR `blog_title` LIKE 'Lorem%'
   OR LOWER(TRIM(`Blog_content`)) = '<p>yes</p>';

DELETE FROM `projects`
WHERE `status` = 0
   OR LOWER(TRIM(`title`)) IN ('yes', 'y')
   OR LOWER(TRIM(`description`)) IN ('test', 'tes');

DELETE FROM `contact_enquiry`
WHERE LOWER(TRIM(`subject`)) IN ('html', 'yes', 'test')
   OR LOWER(TRIM(`message`)) IN ('yes', 'test', 'html');

DELETE FROM `team`
WHERE `status` = 0
   OR LOWER(TRIM(`name`)) = 'sumit gupta'
   OR LOWER(TRIM(`description`)) = 'ye';

DELETE FROM `faq`
WHERE LOWER(TRIM(`question`)) = 'q'
   OR LOWER(TRIM(`answer`)) = 'an';

UPDATE `faq`
SET `answer` = 'We offer functional, usability, performance, compatibility, regression, and basic security testing based on your project requirements.'
WHERE `id` = 29;

DELETE FROM `testimonials`;

DELETE FROM `counters` WHERE `section` IN ('home', 'about');

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('active_clients', '100'),
('active_clients_suffix', '+'),
('active_clients_label', 'Happy Clients'),
('clients_count', '100'),
('clients_suffix', '+'),
('clients_label', 'Happy Clients')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);
