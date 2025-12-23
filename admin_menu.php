<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: index.html"); // Redirect to login page if not logged in
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cit-E Cycling Web Portal</title>
    <!-- Bootstrap for styling -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Background Gradient */
        body {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            font-family: 'Arial', sans-serif;
            color: #fff;
            position: relative;
            overflow-x: hidden;
            padding-top: 50px;
        }

        /* Centering the title */
        h1 {
            text-align: center;
            font-size: 3rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 50px;
        }

        /* Card Styling */
        .card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.8);
        }

        .card-header {
            background-color: #2575fc;
            color: #fff;
            font-size: 1.8rem;
            font-weight: bold;
            padding: 20px;
        }

        .card-body {
            padding: 30px;
        }

        /* Navigation Links */
        .nav-list {
            margin-top: 30px;
            list-style-type: none;
            padding: 0;
        }

        .nav-list li {
            margin-bottom: 20px;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .nav-list li:hover {
            transform: translateX(10px);
            color: #2575fc;
        }

        .nav-list a {
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            transition: color 0.3s ease, text-decoration 0.3s ease;
        }

        .nav-list a:hover {
            color: #2575fc;
            text-decoration: underline;
        }

        /* Logout Button Styling */
        .logout-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #e74c3c;
            color: white;
            border-radius: 5px;
            font-size: 1.2rem;
            text-decoration: none;
            padding: 15px 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .logout-button:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }

        .logout-button:focus {
            outline: none;
        }

        /* Scrollbar Customization */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Mobile responsiveness */
        @media (max-width: 767px) {
            h1 {
                font-size: 2.5rem;
            }

            .nav-list a {
                font-size: 1rem;
            }
        }

    </style>
</head>
<body>

    <!-- Logout Button at the top-right corner -->
    <a href="logout.php" class="logout-button">Logout <i class="sign-out-alt"></i></a>

    <!-- Main Title -->
    <h1>Welcome to Cit-E Cycling</h1>

    <div class="container">
        <!-- Card for Navigation Links -->
        <div class="card">
            <div class="card-header text-center">
                <h2>Admin Dashboard</h2>
                <p>Welcome, Admin! Here are your options:</p>
            </div>
            <div class="card-body">
                <ul class="nav-list">
                    <li><a href="search_form.php"><i class="fas fa-search"></i> Search for clubs or participants</a></li>
                    <li><a href="view_participants_edit_delete.php"><i class="fas fa-users-cog"></i> View and manage participants</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
