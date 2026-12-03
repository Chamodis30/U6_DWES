<?php

// Configuración SMTP mediante variables de entorno.
// No guardar contraseñas reales directamente en el código.

return [
    'host' => getenv('SMTP_HOST') ?: 'smtp.example.com',
    'port' => (int) (getenv('SMTP_PORT') ?: 587),
    'username' => getenv('SMTP_USERNAME') ?: '',
    'password' => getenv('SMTP_PASSWORD') ?: '',
    'encryption' => 'tls',
];
