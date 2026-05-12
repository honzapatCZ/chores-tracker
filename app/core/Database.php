<?php
namespace App\Core;

/**
 * Database - Singleton database connection manager
 * 
 * Provides a single PDO connection to the MySQL database.
 * Uses Singleton Pattern to ensure only one connection exists.
 * 
 * @package App\Core
 * @version 1.0
 */
class Database
{
    /**
     * Singleton instance
     * 
     * @var Database|null
     */
    private static $instance = null;

    /**
     * PDO connection instance
     * 
     * @var \PDO
     */
    private $connection;

    /**
     * Private constructor to prevent direct instantiation.
     * 
     * @throws \PDOException If database connection fails
     */
    private function __construct()
    {
        $config = include('../config/config.php');
        
        try {
            $dsn = "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4";
            $this->connection = new \PDO($dsn, $config['db_user'], $config['db_password'], [
                \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]);
            $this->connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * Gets the singleton instance of Database.
     * 
     * @return Database The singleton instance
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Gets the PDO connection.
     * 
     * @return \PDO The PDO connection instance
     */
    public function getConnection(): \PDO
    {
        return $this->connection;
    }

    /**
     * Executes a SQL query and returns the statement.
     * 
     * @param string $sql The SQL query
     * @param array<mixed> $params The query parameters
     * @return \PDOStatement The prepared statement
     */
    public function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Fetches a single row from the database.
     * 
     * @param string $sql The SQL query
     * @param array<mixed> $params The query parameters
     * @return array<string, mixed>|false The fetched row or false if no row found
     */
    public function fetch(string $sql, array $params = []): array|false
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }

    public function fetchAll($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function insert($table, $data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = $this->connection->prepare($sql);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        $stmt->execute();
        return $this->connection->lastInsertId();
    }

    public function update($table, $data, $where, $whereParams = [])
    {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = :$key";
        }
        $set = implode(', ', $set);
        
        $sql = "UPDATE $table SET $set WHERE $where";
        $stmt = $this->connection->prepare($sql);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        foreach ($whereParams as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        return $stmt->execute();
    }

    public function delete($table, $where, $params = [])
    {
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = $this->connection->prepare($sql);
        return $stmt->execute($params);
    }

    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }

    public function commit()
    {
        return $this->connection->commit();
    }

    public function rollback()
    {
        return $this->connection->rollback();
    }
}