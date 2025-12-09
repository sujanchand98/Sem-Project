<?php
require_once("config/db.php");
require_once("config/hash_password.php");

$hash = new HashPassword();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name       = $_POST["name"];
    $age        = $_POST["age"];
    $username   = $_POST["username"];
    $password   = $hash->make($_POST["password"], 1);
    $bloodGroup = $_POST["blood_group"];
    $phone      = $_POST["phone"];
    $address    = $_POST["address"];
    $role       = $_POST["role"];

    // Validate role
    if (!in_array($role, ["donor", "receiver"])) {
        die("Invalid role selected!");
    }

    // DONOR INSERT
    if ($role === "donor") {

        $sql = "INSERT INTO donors 
                (name, age, blood_group, phone, address, username, password, role)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("sissssss",
            $name,
            $age,
            $bloodGroup,
            $phone,
            $address,
            $username,
            $password,
            $role
        );
    }

    // RECEIVER INSERT
    if ($role === "receiver") {

        // Default values – since your form has no hospital/needed_date inputs
        $defaultHospital = "Unknown";
        $neededDate = NULL;

        $sql = "INSERT INTO receivers 
                (name, blood_group, phone, hospital, username, password, needed_date, role)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("ssssssss",
            $name,
            $bloodGroup,
            $phone,
            $defaultHospital,
            $username,
            $password,
            $neededDate,
            $role
        );
    }

    // Execute Query
    if ($stmt->execute()) {
        $message = "Registration successful as $role!";
    } else {
        $message = "Database Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-6 mx-auto">

        <div class="card shadow">
            <div class="card-header bg-danger text-white text-center">
                <h3>User Registration</h3>
            </div>

            <div class="card-body">

                <form method="POST" action="">

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-select" required>
                            <option value="">Select Blood Group</option>
                            <option>A+</option><option>A-</option>
                            <option>B+</option><option>B-</option>
                            <option>O+</option><option>O-</option>
                            <option>AB+</option><option>AB-</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" required></textarea>
                    </div>

                   <div class="mb-3">
                        <label class="form-label">Who Are You?</label>
                        <select name="role" class="form-select" required>
                            <option value="">Select Role</option>
                            <option value="donor">Donor</option>
                            <option value="receiver">Receiver</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-danger w-100">Register</button>

                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>


