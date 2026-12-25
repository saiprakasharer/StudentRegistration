<?php
function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$submitted = $_SERVER["REQUEST_METHOD"] === "POST";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php if (!$submitted): ?>

    <div class="heading">
        <div class="logo">🎓</div>
        <h1>Student Registration</h1>
        <p>Begin your academic journey</p>
    </div>

    <form method="POST" id="registrationForm">

        <label>Full Name</label>
        <input type="text" name="name"
               placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="Enter 10 digit mobile number"
               pattern="[0-9]{10}" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option>BCA</option>
            <option>BSc</option>
            <option>BCom</option>
            <option>BE</option>
            <option>MCA</option>
        </select>

        <label>Address</label>
        <textarea name="address"
                  placeholder="Enter your address" required></textarea>

        <button type="submit">Register Now</button>
    </form>

<?php else: ?>

    <div class="heading">
        <div class="logo">✓</div>
        <h1>Registration Successful!</h1>
        <p>Your submitted details</p>
    </div>

    <div class="details">
        <p><strong>Name:</strong> <?= clean($_POST["name"]) ?></p>
        <p><strong>Email:</strong> <?= clean($_POST["email"]) ?></p>
        <p><strong>Phone:</strong> <?= clean($_POST["phone"]) ?></p>
        <p><strong>DOB:</strong> <?= clean($_POST["dob"]) ?></p>
        <p><strong>Gender:</strong> <?= clean($_POST["gender"]) ?></p>
        <p><strong>Course:</strong> <?= clean($_POST["course"]) ?></p>
        <p><strong>Address:</strong> <?= clean($_POST["address"]) ?></p>

        <a href="index.php" class="back">Register Again</a>
    </div>

<?php endif; ?>

</div>

<script src="script.js"></script>
</body>
</html>