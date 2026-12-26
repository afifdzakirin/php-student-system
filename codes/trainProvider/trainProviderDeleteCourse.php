<?php
// Include the data connection file
include("../dataconnection.php");

function getInstructorName($instructorID) {
    $connect= mysqli_connect("localhost","root","","tpms");
    $query = "SELECT instructorName FROM instructor WHERE instructorID = '$instructorID'";
    $result = mysqli_query($connect, $query);
    $row = mysqli_fetch_assoc($result);
    return isset($row['instructorName']) ? $row['instructorName'] : '';
}


if (isset($_GET['trainerID'])) {
    $trainerID = $_GET['trainerID'];

    // Fetch trainer name from trainingprovider table
    $sql = "SELECT * FROM trainingprovider WHERE trainerID = '$trainerID'";
    $result = mysqli_query($connect, $sql);
    $row = mysqli_fetch_assoc($result);
    $trainerName = isset($row['trainerName']) ? $row['trainerName'] : '';
}

if (isset($_GET['del'])) {
    $cid = $_GET['courseID'];

    if (isset($_POST['delbtn'])) {
        $sql = "DELETE FROM course WHERE courseID = $cid";
        mysqli_query($connect, $sql);
    
        header("Location: ../trainProvider/listCourse.php?trainerPage&trainerID=<?php echo $trainerID; ?>"); // Redirect to listCourse.php
        exit; // Terminate the current script
    }
}
?>


<html>
<head>
    <title>TPMS - Delete Course</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/trainProvider.css">
    <script>
        function confirmDeletion() {
            return confirm("Are you sure you want to delete this course?");
        }
    </script>
</head>
<body>
    
    <nav>
        <ul>    
        <li><a href="../trainProvider/listCourse.php?trainerPage&trainerID=<?php echo $trainerID; ?>">Home</a></li>
        <li><a href="../main/home.php" class="rightmost">Log Out</a></li>
        </ul>
    </nav>

    <div class="box-section">
        <div class="profile">
            <img src="../images/profile_picture.png" alt="Profile Picture">
            <h2 style="color: white;"><?php echo $trainerName; ?></h2>
        </div>
        <div class="options">
            <a href="../trainProvider/listCourse.php?trainerPage&trainerID=<?php echo $trainerID; ?>">Dashboard</a>
            <a href="../trainProvider/trainProviderCreateCourse.php?trainerID=<?php echo $trainerID; ?>">Create Course</a>
            <a href="#" style="background-color: #004445; color: white;">Delete Course</a>
            <a href="../trainProvider/trainProviderRegisterInstructor.php?trainerID=<?php echo $trainerID; ?>" >Register Instructor </a>
            <a href="../trainProvider/trainProviderViewFeedback.php?trainerPage&trainerID=<?php echo $trainerID; ?>">View Feedback</a>
        </div>
    </div>

    <?php
    if (isset($_GET["del"])) {
        $cid = $_GET["courseID"];
        $sql = "SELECT * FROM course WHERE courseID = '$cid'";
        $result = mysqli_query($connect, $sql);
        $row = mysqli_fetch_assoc($result);
    ?>

    <form id="course-form" method="post" action="">
        <label for="course-name">Course Name:</label>
        <input type="text" id="course-name" name="course-name" value="<?php echo isset($row['courseName']) ? $row['courseName'] : ''; ?>" readonly><br>

        <label for="course-desc">Course Description:</label>
        <textarea id="course-desc" name="course-desc" readonly><?php echo isset($row['courseDesc']) ? $row['courseDesc'] : ''; ?></textarea><br>

        <label for="lesson-1">Lesson 1:</label>
        <textarea id="course-desc" name="lesson-1" readonly><?php echo isset($row['lesson1']) ? $row['lesson1'] : ''; ?></textarea><br>

        <label for="lesson-2">Lesson 2:</label>
        <textarea id="course-desc" name="lesson-2" readonly><?php echo isset($row['lesson2']) ? $row['lesson2'] : ''; ?></textarea><br>

        <label for="lesson-3">Lesson 3:</label>
        <textarea id="course-desc" name="lesson-3" readonly><?php echo isset($row['lesson3']) ? $row['lesson3'] : ''; ?></textarea><br>

        <label for="course-question">Question:</label>
        <textarea id="course-desc" name="course-question" readonly><?php echo isset($row['courseQuestion']) ? $row['courseQuestion'] : ''; ?></textarea><br>

        <label for="course-answer">Answer:</label>
        <textarea id="course-desc" name="course-answer" readonly><?php echo isset($row['courseAnswer']) ? $row['courseAnswer'] : ''; ?></textarea><br>

        <label for="instructor-name">Instructor Name:</label>
        <input type="text" id="instructor-name" name="instructor-name" value="<?php echo isset($row['courseInstructorID']) ? getInstructorName($row['courseInstructorID']) : ''; ?>" readonly><br>


        <label for="course-start">Course Start:</label>
        <input type="date" id="course-start" name="course-start" value="<?php echo isset($row['courseStart']) ? $row['courseStart'] : ''; ?>"><br>

        <label for="course-end">Course End:</label>
        <input type="date" id="course-end" name="course-end" value="<?php echo isset($row['courseEnd']) ? $row['courseEnd']: ''; ?>"><br>

        <label for="course-status">Course Status:</label>
        <select id="course-status" name="course-status" disabled>
            <option value="open" <?php echo (isset($row['courseStatus']) && $row['courseStatus'] == 'open') ? 'selected' : ''; ?>>Open</option>
            <option value="closed" <?php echo (isset($row['courseStatus']) && $row['courseStatus'] == 'closed') ? 'selected' : ''; ?>>Closed</option>
        </select><br>

        <div class="container">
            <input type="submit" name="delbtn" value="Delete" class="create-button" onclick="return confirmDeletion();">
        </div>
    </form>

    <?php 
    }
    ?>
</body>
</html>
