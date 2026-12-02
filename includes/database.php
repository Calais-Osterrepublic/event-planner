<?php
// Replace the three hard-coded login lines below with the shared config
$config = require dirname($_SERVER['DOCUMENT_ROOT']) . '/config/db-final-config.php';

// echo(dirname($_SERVER['DOCUMENT_ROOT']) . '/config/db-config.php');

$dsn = 'mysql:host=' . $config['host'] . ';dbname=event_planner';

// Connect to the database
try 
{
    $db = new PDO(
        $dsn, 
        $config['user'], 
        $config['password'], 
        [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        // Rows come back keyed by column name, such as $movie['title'].
        ]
    );
}
catch(PDOException $ex)
{
    echo($ex->getMessage());
}