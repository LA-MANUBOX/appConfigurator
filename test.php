<?php
session_start();

if (!isset($_SESSION['compteur'])) {
    $_SESSION['compteur'] = 0;
}

$_SESSION['compteur']++;

echo 'Tu as rechargé cette page ' . $_SESSION['compteur'] . ' fois.';