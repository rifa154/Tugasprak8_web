<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'db_rifa');
define('DB_PASS', '');
define('DB_NAME', 'novel_db');

class Database
{
    public $mysqli;

    function __construct()
    {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->mysqli->connect_errno) {
            die("Koneksi gagal: " . $this->mysqli->connect_error);
        }
    }
}
