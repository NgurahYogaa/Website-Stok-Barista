<?php
namespace App\Config;

use mysqli;
use Exception;

class Database
{
    private string $host = 'localhost';
    private string $username = 'root';
    private string $password = '';
    private string $database = 'db_stok_barista';
    private ?mysqli $connection = null;

    public function connect(): mysqli
    {
        if ($this->connection === null) {
            $this->connection = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->database
            );

            if ($this->connection->connect_error) {
                throw new Exception('Koneksi database gagal: ' . $this->connection->connect_error);
            }
        }

        return $this->connection;
    }
}