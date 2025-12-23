<?php
// Start the session
session_start();

// Include connection variables
include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $firstname = $_POST['firstname'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $terms = isset($_POST['terms']) ? $_POST['terms'] : 'no';  // If terms are accepted, store 'yes', otherwise 'no'

    // Check if the terms checkbox is checked
    if ($terms != 'yes') {
        echo "<div class='alert alert-danger'>You must accept the terms and conditions.</div>";
    } else {
        try {
            // Establish connection to the database
            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
            // Set the PDO error mode to exception
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Prepare the INSERT query
            $sql = "INSERT INTO interest (firstname, surname, email) VALUES (:firstname, :surname, :email)";

            // Prepare the statement
            $stmt = $conn->prepare($sql);

            // Bind parameters
            $stmt->bindParam(':firstname', $firstname);
            $stmt->bindParam(':surname', $surname);
            $stmt->bindParam(':email', $email);

            // Execute the statement
            $stmt->execute();

            // Success message
            echo "<div class='alert alert-success'>Thank you for registering your interest!</div>";
        } catch (PDOException $e) {
            // If there's an error, show it
            echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register your interest</title>

    <!-- Bootstrap 4 CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Additional Styles */
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            padding: 50px 0;
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .fade-in {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <div class="container fade-in">
        <h1 class="text-center">Register your interest for future events</h1>
        <p class="text-center">Please fill out the form below</p>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label for="firstname">Firstname</label>
                <input type="text" name="firstname" id="firstname" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="surname">Surname</label>
                <input type="text" name="surname" id="surname" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="form-group form-check">
                <input type="checkbox" name="terms" value="yes" id="agreement" class="form-check-input" required>
                <label for="agreement" class="form-check-label">I accept the terms and conditions</label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>

        <a href="." class="d-block text-center mt-4">Back to index</a>
    </div>

    <!-- Bootstrap 4 and jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
