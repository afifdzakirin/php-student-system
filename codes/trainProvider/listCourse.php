<?php include("../dataconnection.php"); ?>

<html>
<head>
    <title>TPMS - Dashboard</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/trainProvider.css">
</head>
<body>

    
    <?php
        if (isset($_GET['trainerID'])) {
        $trainerID = $_GET['trainerID'];
        } 

        if (isset($_GET["trainerPage"])) {
            $tid = $_GET["trainerID"];
            $sql = "SELECT * FROM trainingprovider WHERE trainerID = '$tid'";
            $result = mysqli_query($connect, $sql);
            $row = mysqli_fetch_assoc($result);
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
            <h2 style="color: white;"> <?php echo isset($row['trainerName']) ? $row['trainerName'] : ''; ?> </h2>

        </div>
        <div class="options">
            <a href="#"style="background-color: #004445; color: white;">Dashboard</a>
            <a href="../trainProvider/trainProviderCreateCourse.php?trainerID=<?php echo $trainerID; ?>">Create Course</a>
            <a href="../trainProvider/trainProviderRegisterInstructor.php?trainerID=<?php echo $trainerID; ?>">Register Instructor</a>
            <a href="../trainProvider/trainProviderViewFeedback.php?trainerPage&trainerID=<?php echo $trainerID; ?>">View Feedback</a>
        </div>
    </div>

    <div class="dashboard-container">
            <h3>Courses</h3>
            <table class="course-table">
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Instructor</th>
                    <th>Status</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>

                <?php
                $sql = "SELECT course.*, instructor.instructorName FROM course JOIN instructor ON course.courseInstructorID = instructor.instructorID WHERE 1";
                $result = mysqli_query($connect, $sql);
                $count = mysqli_num_rows($result);

                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $row['courseName']; ?></td>
                        <td><?php echo $row['courseDesc']; ?></td>
                        <td><?php echo $row['instructorName']; ?></td>
                        <td><?php echo $row['courseStatus']; ?></td>
                        <td>
                            <a href="../trainProvider/trainProviderUpdateCourse.php?trainerID=<?php echo $trainerID; ?>&edit&courseID=<?php echo $row['courseID']; ?>">
                                <img src="../images/edit_icon.png" alt="Edit" class="edit-icon">
                            </a>
                        </td>
                        <td>
                            <a href="../trainProvider/trainProviderDeleteCourse.php?trainerID=<?php echo $trainerID; ?>&del&courseID=<?php echo $row['courseID']; ?>">
                                <img src="../images/delete_icon.png" alt="Delete" class="delete-icon">
                            </a>
                        </td>
                    </tr>
                <?php
                }
                ?>

                        
            </table>
        </div>
    <?php
    }
    ?>
</body>
</html>