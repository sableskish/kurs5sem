<?php
function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function money($sum)
{
    return number_format($sum, 0, '', ' ') . ' ₽';
}
