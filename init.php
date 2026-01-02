<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

date_default_timezone_set('Asia/Jakarta');

function potongTeks($teks, $limit = 50) {
    if (strlen($teks) > $limit) {
        return substr($teks, 0, $limit) . "...";
    }
    return $teks;
}
?>