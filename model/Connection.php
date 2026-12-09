<?php

class Connection
{
  private $conn;
  private $user = 'root';
  private $password = '';
  private $host = 'localhost';
  private $dbname = 'db_vendra';

  public function __construct()
  {
    $this->conn = mysqli_connect(
      $this->host,
      $this->user,
      $this->password,
      $this->dbname
    );

    if ($this->conn->connect_error) {
      die('Gagal terkoneksi ke database: ' . $this->conn->connect_error);
    }
  }

  public function getConnection()
  {
    return $this->conn;
  }
}

// $tesKoneksi = new Connection();
// if ($tesKoneksi->getConnection()) {
//   echo "terhubung ke database";
// }