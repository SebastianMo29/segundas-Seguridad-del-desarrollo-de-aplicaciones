<div class="app">
    <div class="card">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<?php
session_start();
session_destroy();
header("Location: ../index.html");

