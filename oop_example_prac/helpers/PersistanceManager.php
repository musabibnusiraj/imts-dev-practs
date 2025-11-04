<?php

require_once '../../config.php';

/**
 * PersistanceManager class handles database operations using PDO.
 */
class PersistanceManager
{

    private $pdo; // PDO instance for database connection

    /**
     * Constructor: Initializes the PDO connection.
     */
    public function __construct()
    {
        try {
            // Initialize PDO connection with database credentials
            $this->pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Set error mode to exception
            $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // Disable emulated prepares
        } catch (PDOException $e) {
            // Output error message if connection fails
            echo $e->getMessage();
        }
    }

    /**
     * Executes a count query and returns the count.
     * @param string $query SQL query
     * @param array|null $param Query parameters
     * @return mixed Count result
     */
    public function getCount($query, $param = null)
    {
        $result = $this->executeQuery($query, $param, true);
        return $result['c'];
    }

    /**
     * Executes a query and returns the result.
     * @param string $query SQL query
     * @param array|null $param Query parameters
     * @param bool $fetchFirstRecOnly Fetch only the first record if true
     * @return mixed Query result
     */
    public function run($query, $param = null, $fetchFirstRecOnly = false)
    {
        return $this->executeQuery($query, $param, $fetchFirstRecOnly);
    }

    /**
     * Executes an insert query and returns the last inserted row ID.
     * @param string $query SQL query
     * @param array|null $param Query parameters
     * @return mixed Last inserted row ID
     */
    public function insertAndGetLastRowId($query, $param = null)
    {
        return $this->executeQuery($query, $param, true, true);
    }

    /**
     * Executes a query using PDO.
     * @param string $query SQL query
     * @param array|null $param Query parameters
     * @param bool $fetchFirstRecOnly Fetch only the first record if true
     * @param bool $getLastInsertedId Return last inserted ID if true
     * @return mixed Query result or last inserted ID
     */
    private function executeQuery($query, $param = null, $fetchFirstRecOnly = false, $getLastInsertedId = false)
    {
        try {
            $stmt = $this->pdo->prepare($query); // Prepare the SQL statement
            $stmt->execute($param); // Execute with parameters

            if ($getLastInsertedId) {
                // Return last inserted ID for insert queries
                return $this->pdo->lastInsertId();
            }
            if ($fetchFirstRecOnly)
                // Fetch only the first record
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
            else
                // Fetch all records
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmt->closeCursor(); // Close the cursor
            return $result;
        } catch (PDOException $e) {
            // Output error message if query fails
            echo $e->getMessage();
            return -1;
        }
    }
}
