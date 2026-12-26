<?php
// Include the data connection file
include("../dataconnection.php");

// Define a variable for storing error messages
$errorMsg = '';

if (isset($_POST['backbtn'])) {
    $iid = $_GET["instructorID"];
    header("Location: ../instructor/instructorMenu.php?setPage&instructorID=" . $iid);
    exit();
}

// Check if the form is submitted for update
if (isset($_POST['updatebtn'])) {
    // Retrieve form data
    $iid = $_GET["instructorID"];
    $iusername = $_POST["instructor-username"];
    $ipassword = $_POST["instructor-password"];
    $iname = $_POST["instructor-name"];
    $iemail = $_POST["instructor-email"];
    $icontact = $_POST["instructor-contact"];
    $istatus = $_POST["instructor-status"];

    // Perform the database update
    $sql = "UPDATE instructor SET username = '$iusername', 
                                 password = '$ipassword', 
                                 instructorName = '$iname', 
                                 email = '$iemail', 
                                 contact = '$icontact', 
                                 instructorStatus='$istatus'
            WHERE instructorID = '$iid'";

    if (mysqli_query($connect, $sql)) {
        echo "<script>alert('Update successful!');</script>";
    } else {
        $errorMsg = 'Error updating database: ' . mysqli_error($connect);
    }
}

// Retrieve the instructor data
if (isset($_GET["edit"])) {
    $iid = $_GET["instructorID"];
    $sql = "SELECT * FROM instructor WHERE instructorID = '$iid'";
    $result = mysqli_query($connect, $sql);
    $row = mysqli_fetch_assoc($result);
}
?>

<html>
<head>
    <title>Instructor Profile</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/instructor.css">
    <script>
        function confirmUpdate() {
            return confirm("Are you sure you want to update profile?");
        }
    </script>
</head>

<body>

    <?php
    if (isset($_GET["edit"]) && isset($row)) {
        ?>

        <nav>
            <ul>
                <li><a href="../instructor/instructorMenu.php?setPage&instructorID=<?php echo $iid; ?>">Home</a></li>
                <li><a href="../main/home.php" class="rightmost">Log Out</a></li>
            </ul>
        </nav>

        <div class="box-section">
            <div class="profile">
                <img src="../images/profile_picture.png" alt="Profile Picture">
                <h2 style="color: white;"><?php echo $row['instructorName']; ?></h2>

            </div>
            <div class="options">
                <a href="../instructor/instructorMenu.php?setPage&instructorID=<?php echo $iid; ?>">Main Menu</a>
                <a href="../instructor/instructorViewCourse.php?viewCourse&instructorID=<?php echo $iid; ?>">View Course</a>
                <a href="#" style="background-color: #004445; color: white;">Profile</a>
            </div>
        </div>

        <br>

        <div class="dashboard-profile-container">
            <form id="course-form" method="post" action="">
                <?php if (!empty($errorMsg)) { ?>
                    <div class="error-msg"><?php echo $errorMsg; ?></div>
                <?php } ?>

                <label for="instructor-username">Username:</label>
                <input type="text" id="instructor-username" name="instructor-username"
                    value="<?php echo isset($row['username']) ? $row['username'] : ''; ?>"><br>

                <label for="instructor-password">Password:</label>
                <input type="text" id="instructor-password" name="instructor-password"
                    value="<?php echo isset($row['password']) ? $row['password'] : ''; ?>"><br>

                <label for="instructor-name">Instructor Name:</label>
                <input type="text" id="instructor-name" name="instructor-name"
                    value="<?php echo isset($row['instructorName']) ? $row['instructorName'] : ''; ?>"><br>

                <label for="instructor-email">Instructor Email:</label>
                <input type="text" id="instructor-email" name="instructor-email"
                    value="<?php echo isset($row['email']) ? $row['email'] : ''; ?>"><br>

                <label for="instructor-contact">Contact:</label>
                <input type="text" id="instructor-contact" name="instructor-contact"
                    value="<?php echo isset($row['contact']) ? $row['contact'] : ''; ?>"><br>

                <label for="instructor-status">Availability:</label>
                <select id="instructor-status" name="instructor-status">
                    <option value="available" <?php echo (isset($row['instructorStatus']) && 
                        $row['instructorStatus'] == 'available') ? 'selected' : ''; ?>>Available
                    </option>
                    <option value="unavailable" <?php echo (isset($row['instructorStatus']) && 
                        $row['instructorStatus'] == 'unavailable') ? 'selected' : ''; ?>>Unavailable</option>
                </select><br>

                <div class="container">
                    <input type="submit" name="updatebtn" value="Update" class="create-button"
                        onclick="return confirmUpdate();">
                    <input type="submit" name="backbtn" value="Back" class="create-button">
                </div>
            </form>
        </div>

        <?php
    }
    ?>

</body>
</html>
