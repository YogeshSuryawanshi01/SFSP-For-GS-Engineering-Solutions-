<?php
declare(strict_types=1);
// Copy to config/local.php to override these values. Never commit real credentials.
return [
    'db_host' => getenv('SFSP_DB_HOST') ?: '127.0.0.1',
    'db_name' => getenv('SFSP_DB_NAME') ?: 'sfsp',
    'db_user' => getenv('SFSP_DB_USER') ?: 'root',
    'db_pass' => getenv('SFSP_DB_PASS') ?: '',
    'base_url' => getenv('SFSP_BASE_URL') ?: '',
    'debug' => filter_var(getenv('SFSP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN),
];
