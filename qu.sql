UPDATE users SET job_id = NULL;

DELETE FROM jobs;

INSERT INTO jobs (id, job_name) VALUES
(1, 'مسؤول'),
(2, 'محاسب'),
(3, 'تاجر');

INSERT INTO categories (id, name, parent_id, image, created_at, updated_at, notify_admin)
VALUES (
115,
'الصفقات',
NULL,
'1781172421_images (7).jpg',
CURRENT_TIMESTAMP,
CURRENT_TIMESTAMP,
1
);