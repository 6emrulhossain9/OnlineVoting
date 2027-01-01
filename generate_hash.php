<?php
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    echo "CLI use only.";
    exit(1);
}
$password = $argv[1] ?? getenv('PASSWORD') ?: '';
if ($password === '') {
    fwrite(STDERR, "Usage: php generate_hash.php <password>\n");
    exit(1);
}
echo password_hash($password, PASSWORD_DEFAULT) . PHP_EOL;
?>
