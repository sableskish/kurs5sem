<?php
function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function money($sum)
{
    return number_format($sum, 0, '', ' ') . ' ₽';
}

function productImage($name)
{
    if ($name && is_file(__DIR__ . '/../../public/img/' . $name)) {
        return 'img/' . $name;
    }
    return null;
}
