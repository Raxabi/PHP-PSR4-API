<?php

namespace Handler;

use \PDO;

/**
 * This class implements multiple functions for data fetching.
 * 
 * The idea is to abstract the contract from the RequestHandler interface
 */
class Repository {
  private PDO $_pdo;

  /**
   * Creates a new PDO object from the full form of the corresponding PDO type
   */
  private function __construct(string $url, string $user, string $password) {
    $this->_pdo = new PDO($url, $user, $password);
  }

  /**
   * Creates a new instance of the class with an ODBC connection to a Microsoft Access database.
   *
   * @param string $database The full path to the Access database file (.mdb or .accdb).
   * @return self An instance of the class configured with the ODBC connection.
   */
  public static function create(string $host, string $database, string $user, string $password) {
    return new self("mysql:host=$host;port=3306;dbname=$database", $user, $password);
  }

  /**
   * @param array{
   *  dni: string,
   *  iban: string
   * } $where 
   * @return array An array contaning all the fetched data from the database
   */
  public function get(string $table, array $where): array {
    $sql_conditions = [];
    $params = [];

    foreach ($where as $key => $value) {
      $sql_conditions[] = "$key = :$key";
      $params[":$key"] = $value;
    }
    $sql = "SELECT * FROM $table WHERE " . implode(" AND ", $sql_conditions);

    $statement = $this->_pdo->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
  }

  public function post(string $table, array $data): bool {
    $sql_conditions = [];
    $params = [];

    foreach ($data as $key => $value) {
      $sql_conditions[] = ":$key";
      $params[":$key"] = $value;
    }

    $sql = "INSERT INTO $table (" . implode(", ", array_keys($data)) . ") " . "VALUES (" . implode(", ", $sql_conditions) . ");";

    $statement = $this->_pdo->prepare($sql);
    return $statement->execute($params);
  }
}