<?php

$mappa="/projektek/06_MertekegysegValto";
//Útvonal (route) választó (router)

$parsed = parse_url($_SERVER['REQUEST_URI']);
//var_dump($parsed);
$path = $parsed['path'];

//útvonal választó
switch ($path) {
    case $mappa."/":
        
        require('./view/home.php');
        break;
    case $mappa."/valutavalto":
        $mennyit = (int)($_GET['mennyit'] ?? 1);
        $mirol = $_GET['mirol'] ?? "USD";
        $mire = $_GET['mire'] ?? 'HUF';

        $url = "http://localhost:3000/currencies/$mirol";
        $atvaltoTablazat = json_decode(file_get_contents($url), true);
        $url = "http://localhost:3000/currencies";
        $valutak =  json_decode(file_get_contents($url), true);
        $vegeredmeny = $mennyit * $atvaltoTablazat['rates'][$mire];

        require('./view/valutatvalto.php');
        break;

        case $mappa."/hosszvalto":
        $mennyit = (int)($_GET['mennyit'] ?? 1);
        $mirol = $_GET['mirol'] ?? "m";
        $mire = $_GET['mire'] ?? 'mm';

        $url = "http://localhost:3000/hosszusag/$mirol";
        $atvaltoTablazat = json_decode(file_get_contents($url), true);
        $url = "http://localhost:3000/hosszusag";
        $hosszusagok =  json_decode(file_get_contents($url), true);
        $vegeredmeny = $mennyit * $atvaltoTablazat['rates'][$mire];

        require('./view/hosszvalto.php');
        break;

        case $mappa."/mertekegysegvalto":
        $mertekegyseg = ($_GET['mertekegyseg'] ?? "hosszusag");
        $mennyit = (int)($_GET['mennyit'] ?? 1);
        $url = "http://localhost:3000/alapmertekegysegek";
        $alapmertekegysegek = json_decode(file_get_contents($url), true);
        $mirol = $_GET['mirol'] ?? $alapmertekegysegek[$mertekegyseg]['mirol'];
        $mire = $_GET['mire'] ?? $alapmertekegysegek[$mertekegyseg]['mire'];
        // var_dump($alapmertekegysegek[$mirol]);
        // die;
        
        $url = "http://localhost:3000/hosszusag/$mirol";
        $hosszvaltoTablazat = json_decode(file_get_contents($url), true);
        $url = "http://localhost:3000/hosszusag";
        $hosszok =  json_decode(file_get_contents($url), true);
        $vegeredmeny = $mennyit * $atvaltoTablazat['rates'][$mire];

        require('./view/hosszvalto.php');
        break;
    
    default:
        # code...
        require('./view/404.php');
        break;
}