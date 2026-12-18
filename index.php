<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Student Registration</h1>
        <p>Online Application Form</p>
    </div>

    <form id="registrationForm" action="submit.php" method="POST">

        <h3>Personal Information</h3>

        <label>Full Name</label>
        <input type="text" name="fullname"
               placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="Enter 10 digit number"
               pattern="[0-9]{10}" maxlength="10" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Female</option>
            <option>Male</option>
            <option>Other</option>
        </select>

        <h3>Educational Information</h3>

        <label>Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option>Computer Science Engineering</option>
            <option>Information Science Engineering</option>
            <option>Electronics Engineering</option>
            <option>Mechanical Engineering</option>
        </select>

        <label>College Name</label>
        <input type="text" name="college"
               placeholder="Enter college name" required>

        <label>Address</label>
        <textarea name="address"
                  placeholder="Enter your address"
                  required></textarea>

        <button type="submit">Submit Application</button>

    </form>

</div>

</body>
</html>