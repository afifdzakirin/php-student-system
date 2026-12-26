<?php
// Include the data connection file
include("../dataconnection.php");

if (isset($_GET['trainerID'])) {
    $trainerID = $_GET['trainerID'];


    // Fetch trainer name from trainingprovider table
    $sql = "SELECT * FROM trainingprovider WHERE trainerID = '$trainerID'";
    $result = mysqli_query($connect, $sql);
    $row = mysqli_fetch_assoc($result);
    $trainerName = isset($row['trainerName']) ? $row['trainerName'] : '';
}

// Check if the form is submitted for update
if (isset($_POST['updatebtn'])) {
    // Retrieve form data
    $cid = $_GET["courseID"];
    $cname = $_POST["course-name"];
    $cdesc = $_POST["course-desc"];
    $clesson1 = $_POST["lesson-1"];
    $clesson2 = $_POST["lesson-2"];
    $clesson3 = $_POST["lesson-3"];
    $cquestion = $_POST["course-question"];
    $canswer = $_POST["course-answer"];
    $cinstructor = $_POST["instructor-name"];
    $cstart = $_POST["course-start"];
    $cend = $_POST["course-end"];
    $cstatus = $_POST["course-status"];


    // Perform the database update
    $sql = "UPDATE course SET courseName = '$cname', 
                              courseDesc = '$cdesc',
                              lesson1 = '$clesson1',
                              lesson2 = '$clesson2',
                              lesson3 = '$clesson3',
                              courseQuestion = '$cquestion',
                              courseAnswer = '$canswer',
                              courseinstructorID = '$cinstructor',
                              coursestart = '$cstart',
                              courseEnd = '$cend',
                              courseStatus = '$cstatus'
            WHERE courseID = '$cid'";

    if (mysqli_query($connect, $sql)) {
        echo "<script>alert('Update successful!');</script>";
    } else {
        echo "<script>alert('Error updating database: " . mysqli_error($connect) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>TPMS - Update Course</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/trainProvider.css">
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
            <a href="../trainProvider/trainProviderCreateCourse.php?trainerID="<?php echo $trainerID; ?>>Create Course</a>
            <a href="#" style="background-color: #004445; color: white;">Update Course</a>
            <a href="../trainProvider/trainProviderRegisterInstructor.php?trainerID=<?php echo $trainerID; ?>">Register Instructor</a>
            <a href="../trainProvider/trainProviderViewFeedback.php?trainerPage&trainerID=<?php echo $trainerID; ?>">View Feedback</a>
        </div>
    </div>

    <?php
    if (isset($_GET["edit"])) {
        $cid = $_GET["courseID"];
        $sql = "SELECT * FROM course WHERE courseID = '$cid'";
        $result = mysqli_query($connect, $sql);
        $row = mysqli_fetch_assoc($result);

        // Convert date format
        $cstart = isset($row['courseStart']) ? date('Y-m-d', strtotime($row['courseStart'])) : '';
        $cend = isset($row['courseEnd']) ? date('Y-m-d', strtotime($row['courseEnd'])) : '';
        }
    ?>

    <form id="course-form" method="post" action="">
        <label for="course-name">Course Name:</label>
        <input type="text" id="course-name" name="course-name" value="<?php echo isset($row['courseName']) ? $row['courseName'] : ''; ?>"><br>

        <label for="course-desc">Course Description:</label>
        <textarea id="course-desc" name="course-desc"><?php echo isset($row['courseDesc']) ? $row['courseDesc'] : ''; ?></textarea><br>

        <label for="lesson-1">Lesson 1:</label>
        <textarea id="course-desc" name="lesson-1"><?php echo isset($row['lesson1']) ? $row['lesson1'] : ''; ?></textarea><br>

        <label for="lesson-2">Lesson 1:</label>
        <textarea id="course-desc" name="lesson-2"><?php echo isset($row['lesson2']) ? $row['lesson2'] : ''; ?></textarea><br>

        <label for="lesson-3">Lesson 1:</label>
        <textarea id="course-desc" name="lesson-3"><?php echo isset($row['lesson3']) ? $row['lesson3'] : ''; ?></textarea><br>

        <label for="course-question">Question:</label>
        <textarea id="course-desc" name="course-question"><?php echo isset($row['courseQuestion']) ? $row['courseQuestion'] : ''; ?></textarea><br>

        <label for="course-answer">Answer:</label>
        <textarea id="course-desc" name="course-answer"><?php echo isset($row['courseAnswer']) ? $row['courseAnswer'] : ''; ?></textarea><br>



        <label for="instructor-name">Instructor Name:</label>
        <select id="instructor-name" name="instructor-name">
            <?php
            $selectedInstructor = isset($row['courseInstructorID']) ? $row['courseInstructorID'] : '';
            
            // Fetch instructor data with status "available"
            $query = "SELECT instructorID, instructorName FROM instructor WHERE instructorStatus = 'available'";
            $result = mysqli_query($connect, $query);

            // Generate select options
            while ($rowInstructor = mysqli_fetch_assoc($result)) {
                $instructorID = $rowInstructor['instructorID'];
                $instructorName = $rowInstructor['instructorName'];
                $selected = $instructorID == $selectedInstructor ? 'selected' : '';
                echo "<option value='$instructorID' $selected>$instructorName</option>";
            }
            ?>
        </select><br>

        <label for="course-start">Course Start:</label>
        <input type="date" id="course-start" name="course-start" value="<?php echo $cstart; ?>"><br>

        <label for="course-end">Course End:</label>
        <input type="date" id="course-end" name="course-end" value="<?php echo $cend; ?>"><br>

        <label for="course-status">Course Status:</label>
        <select id="course-status" name="course-status">
            <option value="open" <?php echo (isset($row['courseStatus']) && $row['courseStatus'] == 'open') ? 'selected' : ''; ?>>Open</option>
            <option value="closed" <?php echo (isset($row['courseStatus']) && $row['courseStatus'] == 'closed') ? 'selected' : ''; ?>>Closed</option>
        </select><br>
        <div class="container">
            <input type="submit" name="updatebtn" value="Update" class="create-button">
        </div>
    </form>


</body>
</html>
