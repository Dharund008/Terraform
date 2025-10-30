<?php
require_once("db_config.php");

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("<h3>Connection failed: </h3>" . $conn->connect_error);
}

echo "<h2>Connected successfully to DB!</h2>";

$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    email VARCHAR(50)
)");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $conn->query("INSERT INTO users (name, email) VALUES ('$name', '$email')");
}

$result = $conn->query("SELECT * FROM users");

echo "<form method='post'>
<h3>Add New User</h3>
Name: <input type='text' name='name' required>
Email: <input type='email' name='email' required>
<input type='submit' value='Submit'>
</form>";

echo "<h3>Users:</h3><ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>" . $row["name"] . " - " . $row["email"] . "</li>";
}
echo "</ul>";
?>
