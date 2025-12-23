<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Participants</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap for styling -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Body Styling */
        body {
            background: linear-gradient(135deg, #6a11cb, #2575fc); 
            font-family: 'Arial', sans-serif;
            color: #fff;
            padding-top: 50px;
        }

        h1 {
            font-size: 2.5rem;
            color: #fff;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }

        /* Card for better layout */
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
        }

        /* Table Styling */
        .table {
            border-radius: 10px;
            overflow: hidden;
            background-color: #fff;
            margin-top: 20px;
            width: 100%;
        }

        .thead-dark th {
            background-color: #2575fc;
            color: #fff;
            font-weight: bold;
        }

        .table-bordered td, .table-bordered th {
            border: 1px solid #ddd;
        }

        /* Button Styling */
        .button-Dash {
            text-decoration: none;
            color: #fff;
            background-color: #34495e;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1.2rem;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .button-Dash:hover {
            background-color: #2c3e50;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .button-Dash:focus {
            outline: none;
        }

        /* Action Buttons in Table */
        .btn-sm {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: #2575fc;
            border-color: #2575fc;
        }

        .btn-danger {
            background-color: #e74c3c;
            border-color: #e74c3c;
        }

        .btn-sm:hover {
            opacity: 0.9;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            h1 {
                font-size: 1.8rem;
            }

            .button-Dash {
                font-size: 1rem;
                margin-top: 10px;
            }

            /* Make table scrollable on smaller screens */
            .table-responsive {
                overflow-x: auto;
            }

            .table th, .table td {
                padding: 8px;
                font-size: 0.9rem;
            }

            .btn-sm {
                font-size: 0.8rem;
                padding: 4px 8px;
            }
        }
    </style>
</head>
<body>

<div class="container my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
        <h1 class="mb-3 mb-md-0">View Participants (Edit or Delete)</h1>
        <div class="btn-group">
            <a href="index.html" class="btn btn-secondary">Back to Index</a>
            <a href="admin_menu.php" class="button-Dash">Admin Dashboard</a>
        </div>
    </div>

    <?php
    include 'dbconnect.php';
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("
            SELECT p.id, p.firstname, p.surname, p.email, p.power_output, p.distance, p.club_id 
            FROM participant p 
            ORDER BY p.id ASC
        ");
        $stmt->execute();

        echo '<div class="card">';
        echo '<div class="table-responsive">';  // Added responsiveness for table
        echo '<table class="table table-bordered table-striped">';
        echo '<thead class="thead-dark">';
        echo '<tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Surname</th>
                <th>Email</th>
                <th>Power Output</th>
                <th>Distance</th>
                <th>Club ID</th>
                <th>Actions</th>
              </tr>';
        echo '</thead><tbody>';

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['id']) . '</td>';
            echo '<td>' . htmlspecialchars($row['firstname']) . '</td>';
            echo '<td>' . htmlspecialchars($row['surname']) . '</td>';
            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
            echo '<td>' . htmlspecialchars($row['power_output']) . '</td>';
            echo '<td>' . htmlspecialchars($row['distance']) . '</td>';
            echo '<td>' . htmlspecialchars($row['club_id']) . '</td>';
            echo '<td>
                    <a href="edit_participant_form.php?id=' . $row['id'] . '" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete.php?id=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this participant?\')">Delete</a>
                  </td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
        echo '</div>'; // Close table-responsive
        echo '</div>'; // Close card
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
    }
    ?>
</div>

</body>
</html>
