<?php
// Shared helpers. Every page requires connect.php, then functions.php.

// Escapes a value before it is printed in HTML
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
