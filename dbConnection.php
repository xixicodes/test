<?php
$databaseHost = 'localhost';
$databaseName = 'test';
$databaseUsername = 'phpmyadmin';
$databasePassword = 'admin';

// Open a new connection to the MySQL server
$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName); 
