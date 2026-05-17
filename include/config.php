<?php

define("WEB_TITLE","nordivant.com"); // Bank Name
define("WEB_URL","http://localhost:5000"); // No Ending splash
define("WEB_EMAIL","contact@nordivant.com"); // Your Website Email
define("WEB_EMAILPASS","E.Ut%^y_]O$*I^8%"); // Your Website Email
define("WEB_NAME","nordivant"); // Your Website Email

$web_url = WEB_URL;

function dbConnect(){
    $servername = "localhost";
    $username = "root"; //DATABASE USERNAME
    $password = ""; //DATABASE PASSWORD
    $database = "iban"; //DATABASE NAME
    $dns = "mysql:host=$servername;dbname=$database";

    try {
        $conn = new PDO($dns, $username, $password);
        // set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
};
//return dbConnect();

function inputValidation($value)
{
    return trim(htmlspecialchars(htmlentities($value)));
}