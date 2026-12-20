-- Demo data for testing. Every demo account uses the password: Sahayog@123
USE sahayog;

INSERT INTO organisations (name, type, contact, verified) VALUES
('Nepal Relief Network', 'ngo', 'info@nrn.example', 1),
('Bhaktapur Youth Club', 'club', '9801000001', 1),
('Ward 5 Disaster Committee', 'ward', '9801000002', 0);

INSERT INTO users (name, email, phone, password_hash, role, organisation_id, email_verified, created_at) VALUES
('Admin User',       'admin@sahayog.test',       '9800000001', '$2y$12$AmZIZiNL5Gs2iKTwaNdzIODwUtwK17jnj05JS8qkgV5pDT4z0TEzS', 'admin',       NULL, 1, NOW() - INTERVAL 60 DAY),
('Sita Coordinator', 'coordinator@sahayog.test', '9800000002', '$2y$12$AmZIZiNL5Gs2iKTwaNdzIODwUtwK17jnj05JS8qkgV5pDT4z0TEzS', 'coordinator', 1,    1, NOW() - INTERVAL 60 DAY),
('Hari Operator',    'operator@sahayog.test',    '9800000003', '$2y$12$AmZIZiNL5Gs2iKTwaNdzIODwUtwK17jnj05JS8qkgV5pDT4z0TEzS', 'operator',    1,    1, NOW() - INTERVAL 30 DAY),
('Maya Volunteer',   'volunteer@sahayog.test',   '9800000004', '$2y$12$AmZIZiNL5Gs2iKTwaNdzIODwUtwK17jnj05JS8qkgV5pDT4z0TEzS', 'volunteer',   1,    1, NOW() - INTERVAL 20 DAY),
('Ram Reporter',     'reporter@sahayog.test',    '9800000005', '$2y$12$AmZIZiNL5Gs2iKTwaNdzIODwUtwK17jnj05JS8qkgV5pDT4z0TEzS', 'reporter',    NULL, 1, NOW() - INTERVAL 15 DAY),
('Gita Volunteer',   'volunteer2@sahayog.test',  '9800000006', '$2y$12$AmZIZiNL5Gs2iKTwaNdzIODwUtwK17jnj05JS8qkgV5pDT4z0TEzS', 'volunteer',   2,    1, NOW() - INTERVAL 10 DAY);

INSERT INTO volunteer_profiles (user_id, skills, district, available) VALUES
(4, 'medical,driving', 'Kathmandu', 1),
(6, 'rescue,cooking', 'Bhaktapur', 1);

INSERT INTO disaster_zones (name, disaster_type, district, active_from, created_by) VALUES
('Melamchi flood 2026',        'flood',     'Sindhupalchowk', CURDATE() - INTERVAL 5 DAY, 1),
('Kathmandu valley flooding',  'flood',     'Kathmandu',      CURDATE() - INTERVAL 5 DAY, 1),
('Gorkha landslides',          'landslide', 'Gorkha',         CURDATE() - INTERVAL 3 DAY, 1);
