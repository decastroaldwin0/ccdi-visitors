<?php
// DATABASE CONFIG
const HOST   = 'localhost';
const USER   = 'root';
const PWD    = '';
const DBNAME = 'ccdi_db';

// MAIN DB CONNECTION FUNCTION
if (!function_exists('Connect')) {
    function Connect()
    {
        $mysqli = new mysqli(HOST, USER, PWD, DBNAME);

        if ($mysqli->connect_errno) {
            die('Database Connection Failed: ' . $mysqli->connect_error);
        }

        $mysqli->set_charset("utf8");
        return $mysqli;
    }
}

// GLOBAL CONNECTION INSTANCE
$mysqli = Connect();
?>
