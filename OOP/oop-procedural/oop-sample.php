<?php

/**
 * ================== OOP PHP with PDO ===========================
 * ===============================================================
 * 
 * Database connection class
 * This class only handles connecting to the database using PDO.
 */
class Database
{

    // 🔒 Private variables can only be accessed inside this class
    private $host = "localhost";     // Database host (server)
    private $dbname = "shop";     // Database name
    private $username = "root";      // Database username
    private $password = "";          // Database password

    private $conn;                   // Will hold the PDO connection object

    /**
     * 🧠 Public method: accessible from outside the class
     * Connects to the database and returns the PDO object
     */
    public function connect()
    {
        try {
            // Create a new PDO instance (connect to the database)
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname}",
                $this->username,
                $this->password
            );

            // Set PDO to throw exceptions when errors occur
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Return the PDO connection
            return $this->conn;
        } catch (PDOException $e) {
            // Catch any connection errors
            die("Connection failed: " . $e->getMessage());
        }
    }
}


/**
 * User class
 * Handles user-related database operations (add, list, etc.)
 */
class User
{

    // 🔒 Private property to store the database connection
    private $db;

    /**
     * 🧠 Constructor method
     * This method automatically runs when you create a new object of this class.
     * It receives the database connection and stores it in $this->db.
     */
    public function __construct($dbConn)
    {
        $this->db = $dbConn;
    }

    /**
     * 🧠 Public method: can be called from outside the class
     * Adds a new user to the database using prepared statements
     */
    public function addUser($firstName, $lastName, $email)
    {
        // SQL query with named placeholders (:name, :email)
        $sql = "INSERT INTO users (first_name,last_name, email) VALUES (:firstName,:lastName, :email)";

        // Prepare the SQL statement to prevent SQL injection
        $stmt = $this->db->prepare($sql);

        // Bind PHP variables to SQL placeholders
        $stmt->bindParam(":firstName", $firstName);
        $stmt->bindParam(":lastName", $lastName);
        $stmt->bindParam(":email", $email);

        // Execute the query
        $stmt->execute();

        echo "✅ User added successfully<br>";
    }

    /**
     * 🧠 Public method to get all users from the database
     */
    public function getAllUsers()
    {
        // Run the query directly (no variables, so prepare() not needed)
        $stmt = $this->db->query("SELECT * FROM users");

        // Fetch results one by one
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "👤 First Name: " . $row['first_name'] . "  <br> 👤  Last Name: " . $row['last_name'] . " <br> 📧 Email: " . $row['email'] . "<br><br><br>";
        }
    }
}


/**
 * 🧠 Main program section
 * Here we create the objects and use the methods above.
 */

// Create a new Database object
$database = new Database();

// Call the connect() method to get the PDO connection
$db = $database->connect();

// Create a new User object, passing the database connection to it
$user = new User($db);

// Add a new user
$user->addUser("Mohamed Siraj", "Musab", "musab@example.com");

// Display all users
$user->getAllUsers();
