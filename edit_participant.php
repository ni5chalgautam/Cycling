<?php
include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $firstname = $_POST['firstname'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $power_output = $_POST['power_output'];
    $distance = $_POST['distance'];
    $club_id = $_POST['club_id'];

    try {
        $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("
            UPDATE participant 
            SET firstname = :firstname, surname = :surname, email = :email, 
                power_output = :power_output, distance = :distance, club_id = :club_id
            WHERE id = :id
        ");

        $stmt->execute([
            'firstname' => $firstname,
            'surname' => $surname,
            'email' => $email,
            'power_output' => $power_output,
            'distance' => $distance,
            'club_id' => $club_id,
            'id' => $id
        ]);

        // Redirect after successful update
        header("Location: view_participants_edit_delete.php");
        exit;
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Participant Score</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <a href=".">Back to Index</a>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
</div>
</body>
</html>
