 
<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Retrieve data
    $full_name = htmlspecialchars($_GET["full_name"]);
    $dob = htmlspecialchars($_GET["dob"]);
    $age = htmlspecialchars($_GET["age"]);
    $gender = htmlspecialchars($_GET["gender"]);
    $program = htmlspecialchars($_GET["program"]);
    $student_id = htmlspecialchars($_GET["student_id"]);
    $email = htmlspecialchars($_GET["email"]);
    $phone = htmlspecialchars($_GET["phone"]);
    $year = isset($_GET["year"]) ? htmlspecialchars($_GET["year"]) : "Not specified";
    $interests = isset($_GET["interests"]) ? implode(", ", $_GET["interests"]) : "None";
    $hostel = htmlspecialchars($_GET["hostel"]);	

    // Data validation
    $errors = [];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (!is_numeric($age) || $age < 1 || $age > 120) {
        $errors[] = "Age must be a valid number between 1 and 120.";
    }
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone number must be 10 digits.";
    }

    // Display errors if any
    if (!empty($errors)) {
        echo "<h3>Form Submission Failed</h3>";
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
        echo "<a href='index.html'>Go Back</a>";
    } else {
        // Display confirmation message and submitted data
        echo "<h3>Thank you for registering, $full_name! Your information has been saved successfully.</h3>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Field Name</th><th>User Input</th></tr>";
        echo "<tr><td>Full Name</td><td>$full_name</td></tr>";
        echo "<tr><td>Date of Birth</td><td>$dob</td></tr>";
        echo "<tr><td>Age</td><td>$age</td></tr>";
        echo "<tr><td>Gender</td><td>$gender</td></tr>";
        echo "<tr><td>Program Enrolled</td><td>$program</td></tr>";
        echo "<tr><td>Student ID</td><td>$student_id</td></tr>";
        echo "<tr><td>University Email</td><td>$email</td></tr>";
        echo "<tr><td>Phone Number</td><td>$phone</td></tr>";
        echo "<tr><td>Year of Study</td><td>$year</td></tr>";
        echo "<tr><td>Extra-Curricular Interests</td><td>$interests</td></tr>";
        echo "<tr><td>Hostel Accommodation</td><td>$hostel</td></tr>";
        echo "</table>";
    }
} else {
    echo "<h3>Invalid Request</h3>";
}
?>
