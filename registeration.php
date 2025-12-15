<?php
$successMessage = "";
$errorMessage = "";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user input and trim
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        $errorMessage = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Invalid email format!";
    } else {
        $file = "users.json";
        if (file_exists($file)) {
            $jsonData = file_get_contents($file);
            $users = json_decode($jsonData, true);
            if ($users === null) $users = [];
        } else {
            $users = [];
        }

        // Check if email already exists
        $exists = false;
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $errorMessage = "Email already registered!";
        } else {
            // Add new user
            $newUser = [
                "id" => count($users) + 1,
                "name" => $name,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT) // encrypt password
            ];
            $users[] = $newUser;

            // Write back to JSON file
            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                $successMessage = "Registration successful!";
            } else {
                $errorMessage = "Error saving data. Try again!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration System</title>
<link rel="stylesheet" href="index.css">
</head>
<body>
<h1>Registration Form</h1>


<?php if ($successMessage) echo "<div class='success'>$successMessage</div>"; ?>
<?php if ($errorMessage) echo "<div class='error'>$errorMessage</div>"; ?>

<form method="POST" id="registration-form">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Register</button>
</form>

</body>
</html>
