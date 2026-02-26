<?php

return [
    'up' => <<<'SQL'
INSERT INTO universities (name, city, governorate) VALUES
('Cairo University', 'Giza', 'Giza'),
('Ain Shams University', 'Cairo', 'Cairo'),
('Alexandria University', 'Alexandria', 'Alexandria'),
('Mansoura University', 'Mansoura', 'Dakahlia'),
('Assiut University', 'Assiut', 'Assiut');
SQL,
    'down' => 'DELETE FROM universities WHERE name IN (\'Cairo University\', \'Ain Shams University\', \'Alexandria University\', \'Mansoura University\', \'Assiut University\');',
];
