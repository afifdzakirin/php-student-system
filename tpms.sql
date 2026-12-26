-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2023 at 01:39 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tpms`
--

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `courseID` int(11) NOT NULL,
  `courseName` varchar(100) NOT NULL,
  `courseDesc` varchar(250) NOT NULL,
  `lesson1` varchar(200) NOT NULL,
  `lesson2` varchar(200) NOT NULL,
  `lesson3` varchar(200) NOT NULL,
  `courseQuestion` varchar(100) NOT NULL,
  `courseAnswer` varchar(250) NOT NULL,
  `courseStart` date NOT NULL,
  `courseEnd` date NOT NULL,
  `courseStatus` varchar(6) NOT NULL,
  `courseInstructorID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`courseID`, `courseName`, `courseDesc`, `lesson1`, `lesson2`, `lesson3`, `courseQuestion`, `courseAnswer`, `courseStart`, `courseEnd`, `courseStatus`, `courseInstructorID`) VALUES
(1, 'Introduction to Programming', 'An introductory overview of computer programming, covering essential concepts like algorithms, problem-solving, data types, variables, control structures, functions, and input/output operations. Provides a foundation for understanding programming.', 'Variables in programming are containers that hold data values. They have a name and a data type, and their values can be changed during program execution.', 'Control structures in programming allow for decision-making and repetition. Conditional statements like if-else allow different actions based on conditions.', 'Functions are reusable blocks of code that perform specific tasks. They take inputs, called parameters, and can return values. Functions also help break down complex programs into smaller.', 'What is a variable?', 'A variable is a named storage location.', '2023-07-01', '2023-07-31', 'open', 1),
(2, 'Web Development Basics', 'An introductory course on web development, covering HTML, CSS, and JavaScript. Students will learn the fundamentals of building web pages and basic interactivity.', 'HTML is the standard markup language for creating web pages. It provides the structure and content of a web page.', 'CSS is used to style the HTML elements and define their appearance, layout, and positioning on the web page.', 'JavaScript is a programming language that adds interactivity and behavior to web pages. It allows for dynamic content and user interaction.', 'What is the purpose of CSS?', 'CSS is used to style and format HTML elements on a web page.', '2023-08-01', '2023-08-30', 'open', 2),
(3, 'Data Analysis with Python', 'A course on data analysis using the Python programming language. Students will learn how to manipulate, analyze, and visualize data using popular Python libraries like Pandas, NumPy, and Matplotlib.', 'Pandas is a powerful library for data manipulation and analysis. It provides data structures like DataFrames and Series, and functions for data cleaning, transformation, and exploration.', 'NumPy is a library for numerical computing in Python. It provides support for large, multi-dimensional arrays and matrices, along with a collection of mathematical functions.', 'Matplotlib is a plotting library for creating visualizations in Python. It allows for creating various types of charts, plots, and graphs to represent data.', 'What is Pandas?', 'Pandas is a library for data manipulation and analysis in Python.', '2023-09-01', '2023-09-30', 'open', 3),
(4, 'Machine Learning Fundamentals', 'An introductory course on machine learning, covering the basic concepts, algorithms, and techniques used in this field. Students will learn how to build and evaluate machine learning models.', 'Machine learning is a field of artificial intelligence that focuses on developing algorithms and models that can learn and make predictions or decisions without being explicitly programmed.', 'Supervised learning is a type of machine learning where the algorithm learns from labeled examples to make predictions or decisions on unseen data.', 'Unsupervised learning is a type of machine learning where the algorithm learns patterns and relationships in the data without being provided explicit labels or targets.', 'What is machine learning?', 'Machine learning is a field of artificial intelligence that focuses on developing algorithms and models that can learn and make predictions or decisions without being explicitly programmed.', '2023-10-01', '2023-10-31', 'open', 4),
(5, 'Database Management Systems', 'A course on database management systems, covering the design, implementation, and maintenance of relational databases. Students will learn SQL for querying and managing databases.', 'A database is an organized collection of data stored and accessed electronically. It provides a structured way to store, manage, and retrieve data efficiently.', 'SQL (Structured Query Language) is a programming language used for managing and manipulating relational databases. It allows for creating, querying, updating, and deleting data in the database.', 'Database normalization is the process of organizing the fields and tables in a database to minimize redundancy and improve data integrity.', 'What is a database?', 'A database is an organized collection of data stored and accessed electronically.', '2023-11-01', '2023-11-30', 'open', 5),
(6, 'Introduction to Artificial Intelligence', 'An introductory course on artificial intelligence (AI), covering the basic concepts, algorithms, and applications. Students will learn about machine learning, natural language processing, computer vision, and AI ethics.', 'Machine learning is a subfield of AI that focuses on developing algorithms that can learn from and make predictions or decisions based on data.', 'Natural language processing (NLP) is a subfield of AI that focuses on the interaction between computers and human language. It involves tasks such as text processing, sentiment analysis, and language ', 'Computer vision is a subfield of AI that focuses on enabling computers to interpret and understand visual information from images or videos.', 'What is artificial intelligence?', 'Artificial intelligence (AI) refers to the simulation of human intelligence in machines that are programmed to think and learn like humans.', '2023-12-01', '2023-12-31', 'open', 6),
(7, 'Cybersecurity Fundamentals', 'A course on the fundamentals of cybersecurity, covering topics such as network security, cryptography, secure coding practices, and threat detection. Students will learn how to identify and mitigate common cybersecurity risks.', 'Network security involves implementing measures to protect computer networks from unauthorized access, misuse, and other security threats.', 'Cryptography is the practice of securing communication by converting information into a form that is unreadable by unauthorized parties. It involves techniques such as encryption and decryption.', 'Secure coding practices involve writing software code in a way that minimizes vulnerabilities and protects against potential security threats.', 'What is network security?', 'Network security involves implementing measures to protect computer networks from unauthorized access, misuse, and other security threats.', '2024-01-01', '2024-01-31', 'open', 7);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedbackID` int(11) NOT NULL,
  `studentID` int(11) NOT NULL,
  `courseID` int(11) NOT NULL,
  `feedbackCourse` varchar(200) NOT NULL,
  `feedbackInstructor` varchar(200) NOT NULL,
  `feedbackOther` varchar(200) NOT NULL,
  `feedbackDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedbackID`, `studentID`, `courseID`, `feedbackCourse`, `feedbackInstructor`, `feedbackOther`, `feedbackDate`) VALUES
(1, 1, 1, 'Great course content!', 'The instructor was very knowledgeable.', 'The online platform was easy to use.', '2023-06-01'),
(2, 2, 1, 'Lack of practical examples in the course.', 'The instructor should provide more clarification.', 'The course materials were hard to access.', '2023-06-02'),
(3, 1, 2, 'The course was too challenging.', 'The instructor was not responsive to questions.', 'The class discussions were engaging.', '2023-06-03'),
(4, 3, 2, 'The course was well-structured and organized.', 'The instructor provided valuable insights.', 'The online quizzes were too difficult.', '2023-06-04'),
(5, 2, 3, 'The course content was outdated.', 'The instructor needs to improve delivery.', 'The group projects were collaborative.', '2023-06-05');

-- --------------------------------------------------------

--
-- Table structure for table `instructor`
--

CREATE TABLE `instructor` (
  `instructorID` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(30) NOT NULL,
  `instructorName` varchar(40) NOT NULL,
  `email` varchar(25) NOT NULL,
  `contact` varchar(13) NOT NULL,
  `instructorStatus` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructor`
--

INSERT INTO `instructor` (`instructorID`, `username`, `password`, `instructorName`, `email`, `contact`, `instructorStatus`) VALUES
(1, 'faiez_k', 'faiez123', 'Faiez Kamarul', 'faiezkab@example.com', '0197903008', 'available'),
(2, 'dinaAmli', 'dina123', 'Addina Amli', 'addinaamli@gmail.com', '01147483647', 'unavailable'),
(3, 'jerp', 'zaf123', 'Zafirah Syazana', 'jerp@yahoo.com', '01234567890', 'unavailable'),
(4, 'luqman_s', 'luqman123', 'Luqman Syakir', 'luqman@yahoo.com', '01214783647', 'available'),
(5, 'afifNemo', 'nemo123', 'Afif Dzakirin', 'nemo@gmail.com', '01110352050', 'available'),
(6, 'naddy', '1210', 'Ayesha Nadhilah', 'naddy@gmail.com', '0111035050', 'available'),
(7, 'areefrhn', 'areef123', 'Areef Farhan', 'areefrhn@yahoo.com', '0111035205', 'available'),
(8, 'tyswift', 'swifty123', 'Taylor Swift', 'tyswift@gmail.com', '0117357664', 'available');

-- --------------------------------------------------------

--
-- Table structure for table `savecourse`
--

CREATE TABLE `savecourse` (
  `saveCourseID` int(11) NOT NULL,
  `studentID` int(11) NOT NULL,
  `courseID` int(11) NOT NULL,
  `answer` varchar(250) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `savecourse`
--

INSERT INTO `savecourse` (`saveCourseID`, `studentID`, `courseID`, `answer`, `status`) VALUES
(1, 1, 1, 'A named storage location', 'Complete'),
(2, 2, 1, 'A storage location', 'InProgress'),
(3, 1, 2, 'unique identifier for a record in the database', 'InProgress'),
(4, 1, 5, '', 'InProgress'),
(5, 3, 1, '', 'InProgress'),
(6, 5, 1, '', 'InProgress'),
(7, 6, 1, '', 'InProgress');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `studentID` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(30) NOT NULL,
  `studentName` varchar(40) NOT NULL,
  `email` varchar(30) NOT NULL,
  `gender` varchar(6) NOT NULL,
  `DoB` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`studentID`, `username`, `password`, `studentName`, `email`, `gender`, `DoB`) VALUES
(1, 'apam', 'afy123', 'Afif Afham', 'apam@example.com', 'Male', '2000-01-01'),
(2, 'hanisahh', 'danke', 'Hanisa Hishamuddin', 'hanisahh@example.com', 'Female', '2001-02-02'),
(3, 'john.doe', 'P@ssw0rd123', 'John Doe', 'john.doe@example.com', 'Male', '2002-03-03'),
(4, 'jane.smith', 'S3cur3P@ss', 'Jane Smith', 'jane.smith@example.com', 'Female', '2003-04-04'),
(5, 'mike.wilson', 'W1ls0n!23', 'Mike Wilson', 'mike.wilson@example.com', 'Male', '2004-05-05'),
(6, 'emily.jones', 'J0n3sPass', 'Emily Jones', 'emily.jones@example.com', 'Female', '2005-06-06');

-- --------------------------------------------------------

--
-- Table structure for table `trainingprovider`
--

CREATE TABLE `trainingprovider` (
  `trainerID` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `trainerName` varchar(20) NOT NULL,
  `password` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainingprovider`
--

INSERT INTO `trainingprovider` (`trainerID`, `username`, `trainerName`, `password`, `email`) VALUES
(1, 'provider1', 'Elon Musk', 'root1', 'provider1@example.com'),
(2, 'provider2', 'Mark Zuckerberg', 'root2', 'provider2@example.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`courseID`),
  ADD KEY `fk_course_instructor` (`courseInstructorID`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedbackID`),
  ADD KEY `fk_feedback_studentID` (`studentID`),
  ADD KEY `fk_feedback_courseID` (`courseID`);

--
-- Indexes for table `instructor`
--
ALTER TABLE `instructor`
  ADD PRIMARY KEY (`instructorID`);

--
-- Indexes for table `savecourse`
--
ALTER TABLE `savecourse`
  ADD PRIMARY KEY (`saveCourseID`),
  ADD KEY `fk_save_course` (`courseID`),
  ADD KEY `fk_save_student` (`studentID`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`studentID`);

--
-- Indexes for table `trainingprovider`
--
ALTER TABLE `trainingprovider`
  ADD PRIMARY KEY (`trainerID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `courseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedbackID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `instructor`
--
ALTER TABLE `instructor`
  MODIFY `instructorID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `savecourse`
--
ALTER TABLE `savecourse`
  MODIFY `saveCourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `studentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `trainingprovider`
--
ALTER TABLE `trainingprovider`
  MODIFY `trainerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `fk_course_instructor` FOREIGN KEY (`courseInstructorID`) REFERENCES `instructor` (`instructorID`);

--
-- Constraints for table `savecourse`
--
ALTER TABLE `savecourse`
  ADD CONSTRAINT `fk_save_course` FOREIGN KEY (`courseID`) REFERENCES `course` (`courseID`),
  ADD CONSTRAINT `fk_save_student` FOREIGN KEY (`studentID`) REFERENCES `student` (`studentID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
