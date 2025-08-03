<?php
session_start();
if (isset($_POST['role'])) {
    $_SESSION['role'] = $_POST['role'];
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Login Role</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 350px;
            background-color: #fff;
            margin: 100px auto;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
        }

        button {
            width: 100%;
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px;
            margin: 10px 0;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Masuk Sebagai</h2>
        <form method="POST">
            <button type="submit" name="role" value="guest">Pengunjung</button>
            <button type="submit" name="role" value="admin">Admin</button>
        </form>
    </div>
</body>
</html>
