<?php
include("../dataconnection.php");

if (isset($_GET['trainerID'])) {
    $trainerID = $_GET['trainerID'];

    // Fetch trainer name from trainingprovider table
    $sql = "SELECT * FROM trainingprovider WHERE trainerID = '$trainerID'";
    $result = mysqli_query($connect, $sql);
    $row = mysqli_fetch_assoc($result);
    $trainerName = isset($row['trainerName']) ? $row['trainerName'] : '';
}


if (isset($_POST["submitbtn"])) {
    $iname = $_POST["name"];
    $iemail = $_POST["email"];
    $icontact = $_POST["contact"];
    $iusername = $_POST["username"];
    $ipass = $_POST["password"];
    $istatus = "available";

    $sql = "INSERT INTO instructor (instructorName, email, contact,username, password, instructorStatus) 
    VALUES ('$iname', '$iemail', '$icontact', '$iusername', '$ipass', '$istatus')";

    $abc = mysqli_query($connect, $sql);

    if (!$abc) {
        die("Failed to create account");
    } else {
        echo "Created Successfully";
    }
}
?>

<!DOCTYPE html>

<html>

<head>
    <title>TPMS - Register Instructor</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/trainProvider.css">
    <link rel="stylesheet" type="text/css" href="../css/styles/register.css">

    <script>
        function showMessage() {
            alert("Course Created");
        }
    </script>

</head>

<body>
    <?php
    if (isset($_GET['trainerID'])) {
        $trainerID = $_GET['trainerID'];
    }

    ?>

    <nav>
        <ul>
            <li><a href="../trainProvider/listCourse.php?trainerPage&trainerID=<?php echo $trainerID; ?>">Home</a></li>
            <li><a href="../main/home.php" class="rightmost">Log Out</a></li>
        </ul>
    </nav>


    <div class="box-section">
        <div class="profile">
            <img src="../images/profile_picture.png" alt="Profile Picture">
            <h2 style="color: white;">
                <?php echo $trainerName; ?>
            </h2>

        </div>
        <div class="options">
            <a href="../trainProvider/listCourse.php?trainerPage&trainerID=<?php echo $trainerID; ?>">Dashboard</a>
            <a href="../trainProvider/trainProviderCreateCourse.php?trainerID=<?php echo $trainerID; ?>">Create
                Course</a>
            <a href="#" style="background-color: #004445; color: white;">Register Instructor </a>
            <a href="../trainProvider/trainProviderViewFeedback.php?trainerPage&trainerID=<?php echo $trainerID; ?>">View Feedback</a>
        </div>
    </div>


    <div>
        <form id="registerForm" method="POST" action="">
            <h2>Sign Up Instructor</h2>
            <div class="userBox">
                <label>Instructor Name</label>
                <input type="text" name="name" required="">
            </div>
            <div class="userBox">
                <label>Email</label>
                <input type="email" name="email" required="">
            </div>
            <div class="userBox">
                <label>Contact Number</label>
                <input type="tel" name="contact" required="">
            </div>
            <div class="userBox">
                <label>Username</label>
                <input type="text" name="username" required="">
            </div>
            <div class="userBox">
                <label>Password</label>
                <input type="password" name="password" required="">
            </div>

            <div class="center">
                <button class="button buttonRegister" type="submit" name="submitbtn" style="font-size: 16px;">Register</button>
            </div>

        </form>

    </div>

</body>

</html>