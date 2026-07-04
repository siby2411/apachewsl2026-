<?php

function escape($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function formatMoney($value) {
    return number_format((float)$value, 0, ',', ' ') . ' FCFA';
}

function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}
?>
