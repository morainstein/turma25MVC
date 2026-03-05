<?php

namespace Morainstein\Mvc\Utils;

use PDO;

trait Util
{
  static public function generateConn() : PDO
  {
    include_once __DIR__."/../../config.php";

    $pdo = new PDO("mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME,DB_USER,DB_PASS);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

    return $pdo;
  }

}