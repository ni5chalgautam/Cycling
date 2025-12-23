<?php
include 'dbconnect.php';

if (!isset($_GET['id'])) {
    echo "No participant ID provided.";
    exit;
}

$participant_id = $_GET['id'];

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
    $stmt->execute(['id' => $participant_id]);
    $participant = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$participant) {
        echo "Participant not found.";
        exit;
    }

    // Fetch clubs for dropdown
    $clubs = $conn->query("SELECT id, name FROM club")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Participant</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Body Styling */
        body {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            font-family: 'Arial', sans-serif;
            color: #fff;
            padding-top: 50px;
        }

        /* Header Styling */
        h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
        }

        /* Card Styling */
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
        }

        /* Form Styling */
        .form-group label {
            font-weight: bold;
            color: #2575fc;
        }

        .form-control {
            border-radius: 5px;
            padding: 10px;
        }

        .btn-primary {
            background-color: #2575fc;
            border-color: #2575fc;
            width: 100%;
            padding: 12px;
            border-radius: 5px;
            font-size: 1.2rem;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2c3e50;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #34495e;
            border-color: #34495e;
            width: 100%;
            padding: 12px;
            border-radius: 5px;
            font-size: 1.2rem;
            transition: background-color 0.3s ease, transform 0.3s ease;
            margin-top: 10px;
        }

        .btn-secondary:hover {
            background-color: #2c3e50;
            transform: translateY(-2px);
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            h2 {
                font-size: 1.5rem;
            }

            .btn-primary, .btn-secondary {
                font-size: 1rem;
            }
        }

        /* Back Button */
        .btn-back {
            background-color: #e74c3c;
            border-color: #e74c3c;
            margin-bottom: 20px;
            padding: 10px 15px;
            font-size: 1rem;
            border-radius: 5px;
        }

        .btn-back:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <!-- Back to Index button -->
    <a href="." class="btn btn-back mb-3">Back to Index</a>
    <div class="card">
        <h2>Edit Participant</h2>
        <form action="edit_participant.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($participant['id']) ?>">

            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="firstname" class="form-control" value="<?= htmlspecialchars($participant['firstname']) ?>" required>
            </div>

            <div class="form-group">
                <label>Surname:</label>
                <input type="text" name="surname" class="form-control" value="<?= htmlspecialchars($participant['surname']) ?>" required>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($participant['email']) ?>" required>
            </div>

            <div class="form-group">
                <label>Power Output:</label>
                <input type="number" step="0.01" name="power_output" class="form-control" value="<?= htmlspecialchars($participant['power_output']) ?>">
            </div>

            <div class="form-group">
                <label>Distance:</label>
                <input type="number" step="0.01" name="distance" class="form-control" value="<?= htmlspecialchars($participant['distance']) ?>">
            </div>

            <div class="form-group">
                <label>Club Id:</label>
                <select name="club_id" class="form-control" required>
                    <?php foreach ($clubs as $club): ?>
                        <option value="<?= $club['id'] ?>" <?= ($club['id'] == $participant['club_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($club['id']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Participant</button>
            <a href="view_participants_edit_delete.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
