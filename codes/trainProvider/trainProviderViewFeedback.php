<?php include("../dataconnection.php"); ?>

<html>

<head>
    <title>TPMS - View Feedback</title>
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
                <h2 style="color: white;">
                    <?php echo isset($row['trainerName']) ? $row['trainerName'] : ''; ?>
                </h2>

            </div>
            <div class="options">
            <a href="../trainProvider/listCourse.php?trainerPage&trainerID=<?php echo $trainerID; ?>">Dashboard</a>
                <a href="../trainProvider/trainProviderCreateCourse.php?trainerID=<?php echo $trainerID; ?>">Create
                    Course</a>
                <a href="../trainProvider/trainProviderRegisterInstructor.php?trainerID=<?php echo $trainerID; ?>">Register
                    Instructor</a>
                <a href="#" style="background-color: #004445; color: white;">View Feedback</a>
            </div>
        </div>
        
        <div class="dashboard-container">
            <h3>Courses</h3>
            <table class="course-table">
                <tr>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Instructor</th>
                    <th>Other FeedBack</th>
                    <th>Date</th>
                </tr>

                <?php
                $sql = "SELECT f.*, s.studentName, i.instructorName, c.courseName
                FROM feedback f
                JOIN student s ON f.studentID = s.studentID
                JOIN instructor i ON f.courseID = i.instructorID
                JOIN course c ON f.courseID = c.courseID;";
                $result = mysqli_query($connect, $sql);
                $count = mysqli_num_rows($result);

                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $row['studentName']; ?></td>
                        <td><strong><?php echo $row['courseName']; ?> :</strong><br>
                        <?php echo $row['feedbackCourse']; ?>
                    </td>
                        <td><strong><?php echo $row['instructorName']; ?> :</strong><br>
                        <?php echo $row['feedbackInstructor']; ?>
                    </td>
                        <td><strong><?php echo $row['instructorName']; ?> :</strong><br>
                        <?php echo $row['feedbackOther']; ?>
                    </td>
                    <td><?php echo $row['feedbackDate']; ?></td>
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