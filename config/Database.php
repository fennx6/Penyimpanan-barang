<?php

class Database {
    private $host = "192.168.18.223";
    private $user = "angga184";
    private $pass = "angga13456";
    private $db   = "db_inventaris";
    public $koneksi;

    public function __construct() {
        $this->koneksi = mysqli_connect($this->host, $this->user, $this->pass, $this->db);

        if (!$this->koneksi) {
            die("Koneksi Database Gagal: " . mysqli_connect_error());
        }
    }

    public function getConnection() {
        return $this->koneksi;
    }
}