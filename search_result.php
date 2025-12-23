<?php
include 'dbconnect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f8;
    color: #2c3e50;
    padding: 20px;
    margin: 0;
}

a {
    display: inline-block;
    margin-bottom: 20px;
    text-decoration: none;
    color: #2980b9;
    font-weight: bold;
    transition: color 0.3s;
}

a:hover {
    color: #1c5980;
}

h2 {
    color: #34495e;
    margin-top: 30px;
    margin-bottom: 15px;
}

table {
    border-collapse: collapse;
    width: 100%;
    background-color: #ffffff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    margin-bottom: 30px;
}

th, td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
}

th {
    background-color: #3498db;
    color: white;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
}

p {
    font-size: 1.1em;
    color: #e74c3c;
}

    </style>
</head>
<body>
    <a href="search_form.php">Back to Search Form</a>

<?php
try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Participant Search
    if (isset($_POST['participant']) && isset($_POST['firstname']) && !empty($_POST['firstname'])) {
        $firstname = strtolower(trim($_POST['firstname']));
        echo "<h2>Participant Search Results for: $firstname</h2>";

        $sql = "SELECT * FROM participant WHERE LOWER(firstname) LIKE :term OR LOWER(surname) LIKE :term";
        $stmt = $conn->prepare($sql);
        $searchTerm = "%" . $firstname . "%";
        $stmt->bindParam(':term', $searchTerm, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<table border='1'>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Power Output</th>
                        <th>Distance</th>
                        <th>Club ID</th>
                    </tr>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['firstname']}</td>
                        <td>{$row['surname']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['power_output']}</td>
                        <td>{$row['distance']}</td>
                        <td>{$row['club_id']}</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No participants found.</p>";
        }
    }

    // Club Search
    elseif (isset($_POST['club']) && !empty($_POST['club'])) {
        $club = strtolower(trim($_POST['club']));
        echo "<h2>Club Search Results for: $club</h2>";

        $sql = "SELECT * FROM club WHERE LOWER(name) LIKE :club";
        $stmt = $conn->prepare($sql);
        $clubTerm = "%" . $club . "%";
        $stmt->bindParam(':club', $clubTerm, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<table border='1'>
                    <tr>
                        <th>Club ID</th>
                        <th>Club Name</th>
                        <th>Location</th>
                    </tr>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['location']}</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No clubs found.</p>";
        }
    } else {
        echo "<p>Please enter a search term.</p>";
    }

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>
</body>
</html>
