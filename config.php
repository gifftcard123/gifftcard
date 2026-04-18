
<?php

require_once __DIR__ . '/env.php';

return [
    'api_base'  => env_value('RUGIFT_API_BASE', 'https://api.business.rugift.in/'),
    'login_url'  => env_value('RUGIFT_LOGIN_URL', 'https://api.business.rugift.in/api/v1/rg/token'),
    'list_url'   => env_value('RUGIFT_LIST_URL', 'https://api.business.rugift.in/api/v1/rg/brand_list'),
    'username'  => env_value('RUGIFT_USERNAME'),
    'password'  => env_value('RUGIFT_PASSWORD'),
    'client_id' => env_value('RUGIFT_TOKEN_CLIENT_ID'),
    'x_api_key' => env_value('RUGIFT_X_API_KEY'),
    'token_file' => env_value('RUGIFT_TOKEN_FILE', __DIR__ . '/token.json'),
    'encryption_key'    => env_value('RUGIFT_ENCRYPTION_KEY'),
    'encryption_iv'     => env_value('RUGIFT_ENCRYPTION_IV')
    










