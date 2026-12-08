
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "school_credentials";

class DatabaseConnectionFactory
{
    public static function create($host, $username, $password, $database)
    {
        $connection = new mysqli($host, $username, $password, $database);

        if ($connection->connect_error) {
            die("Database connection failed: " . $connection->connect_error);
        }

        $connection->set_charset("utf8mb4");

        return $connection;
    }
}

$conn = DatabaseConnectionFactory::create(
    $host,
    $username,
    $password,
    $database
);

?>
