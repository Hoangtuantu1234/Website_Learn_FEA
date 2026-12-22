<?php

require __DIR__.'/../vendor/autoload.php';

// Isolate test encryption and ignore any cached application configuration.
$_ENV['APP_KEY'] = $_SERVER['APP_KEY'] = 'base64:'.base64_encode(random_bytes(32));
$_ENV['APP_CONFIG_CACHE'] = $_SERVER['APP_CONFIG_CACHE'] = 'bootstrap/cache/phpunit-config.php';
