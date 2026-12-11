<?php
require_once __DIR__.'/../config.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url($path='')
{
    return rtrim(BASE_URL, '/').'/'.ltrim($path, '/');
}
