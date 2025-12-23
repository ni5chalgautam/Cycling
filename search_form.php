<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search Form</title>
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #eef2f5;
    color: #2c3e50;
    padding: 30px;
    margin: 0;
}

a {
    text-decoration: none;
    color: #3498db;
    font-weight: bold;
    display: inline-block;
    margin-bottom: 20px;
}

a:hover {
    color: #1d6fa5;
}

h1 {
    font-size: 2em;
    margin-bottom: 10px;
    color: #34495e;
}

h2 {
    margin-top: 30px;
    color: #2c3e50;
}

form {
    background-color: #fff;
    padding: 20px;
    margin-top: 10px;
    margin-bottom: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    max-width: 500px;
}

p {
    font-weight: bold;
    margin-bottom: 8px;
}

input[type="text"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 15px;
    box-sizing: border-box;
}

input[type="submit"] {
    background-color: #3498db;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s;
}

input[type="submit"]:hover {
    background-color: #217dbb;
}
.button-Dash {
    text-decoration: none; 
    color: #fff; 
    background-color:rgb(98, 100, 102); 
    padding: 10px 20px; 
    border-radius: 5px; 
    font-size: 1.2rem;
    transition: background-color 0.3s ease, transform 0.3s ease;
}


.button-Dash:hover {
    color: #fff;
    background-color: rgb(98, 100, 102);
    text-decoration: none; 
    transform: translateY(-2px); 
    cursor: pointer; 
}


.button-Dash:focus {
    outline: none; 
}
    </style>
</head>
<body>
    <a href=".">Back to index</a>
    <h1>Search for participants or clubs</h1>

    <!-- Form for searching participants -->
    <h2>Search for an individual participant</h2>
    <form action="search_result.php" method="POST">
    <p>Participant firstname or surname:</p>
    <input type="text" name="firstname" required><br>
    <input type="hidden" name="participant" value="1"> <!-- Identifies this form as participant search -->
    <input type="Submit" value="Search">
</form>

    
    <!-- Form for searching clubs -->
    <h2>Search for a club / team</h2>
    <form action="search_result.php" method="POST">
        <p>Club name:</p>
        <input type="text" name="club" required><br>
        <input type="Submit" value="Search">
    </form>
    <a href="admin_menu.php" class="button-Dash">Admin Dashboard</a>
</body>

</html>