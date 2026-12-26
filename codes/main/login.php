<?php
// a database connection
include("../dataconnection.php");

if (isset($_POST["submitbtn"])) {
  // Retrieve the input values from the form
  $username = $_POST["username"];
  $password = $_POST["password"];

  // Prepare a SQL statement to check if the user is a student
  $studentsql = "SELECT * FROM student  WHERE (username = '$username' OR email = '$username') AND password = '$password'";

  // Execute the SQL statement
  $studentResult = mysqli_query($connect, $studentsql);

  // Check if a student row is returned
  if (mysqli_num_rows($studentResult) == 1) {

    $row = mysqli_fetch_assoc($studentResult);
    $studentID = $row['studentID'];


    // Redirect to student menu page
    header('Location: ../student/studentMain.php?setPage&studentID=' . $studentID);
    exit();
  }


  // Prepare a SQL statement to check if the user is an instructor
  $instructorsql = "SELECT * FROM instructor WHERE (username = '$username' OR email = '$username') AND password = '$password'";

  // Execute the SQL statement
  $instructorResult = mysqli_query($connect, $instructorsql);

  // Check if an instructor row is returned
  if (mysqli_num_rows($instructorResult) == 1) {

    $row = mysqli_fetch_assoc($instructorResult);
    $instructorID = $row['instructorID'];

    // Redirect to instructor page
    header('Location: ../instructor/instructorMenu.php?setPage&instructorID=' . $instructorID);
    exit();
  }


  // Prepare a SQL statement to check if the user is an training provider
  $trainersql = "SELECT * FROM trainingprovider WHERE (username = '$username' OR email = '$username') AND password = '$password'";

  // Execute the SQL statement
  $trainerResult = mysqli_query($connect, $trainersql);

  // Check if an admin row is returned
  if (mysqli_num_rows($trainerResult) == 1) {

    $row = mysqli_fetch_assoc($trainerResult);
    $trainerID = $row['trainerID'];

    // Redirect to admin page
    header('Location: ../trainProvider/listCourse.php?trainerPage&trainerID=' . $trainerID);
    exit();
  }
  // User not found or invalid credentials, redirect to an error page or display an error message
  echo "Invalid credentials. Please try again.";
}
?>




<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" type="text/css" href="../css/styles/main.css">
  <link rel="stylesheet" type="text/css" href="../css/styles/login.css">
  <title>Login Menu</title>
</head>

<body>
  <nav>
    <ul>
      <li><a href="../main/home.php">Home</a></li>
      <li><a href="../main/about.php">About Us</a></li>
      <li><a href="../main/login.php" class="rightmost">Log In</a></li>
    </ul>
  </nav>

  <div class="loginBox">
    <h2>Login</h2>
    <form method="POST" action="">
      <div class="userBox">
        <label>Username</label>
        <input type="text" name="username" required="">
      </div>
      <div class="userBox">
        <label>Password</label>
        <input type="password" name="password" required="">
      </div>
      <div class="center">
        <button class="button buttonLogin" type="submit" name="submitbtn">Log in</button>
      </div>
    </form>
    <br>
    <p>If you have not register yet, click <a href='../main/signup.php'>Register</a>.</p>
  </div>

</body>

</html>