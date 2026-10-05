<?php
$conn = mysqli_connect("localhost", "root", "", "php_lab");

if (!$conn) die("Database connection failed");

$tab = $_GET['tab'] ?? 'courses';

/* Course */
if (isset($_POST['course'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $status = $_POST['status'];

    if ($id) {
        $sql = "UPDATE courses SET title='$title', duration='$duration',
                status='$status', updated_at=NOW() WHERE id=$id";
    } else {
        $sql = "INSERT INTO courses(title,duration,status,created_at)
                VALUES('$title','$duration','$status',NOW())";
    }

    mysqli_query($conn, $sql);
    header("Location: question31.php?tab=courses");
    exit;
}

if (isset($_POST['delete_course'])) {
    mysqli_query($conn, "DELETE FROM courses WHERE id=".$_POST['id']);
    header("Location: question31.php?tab=courses");
    exit;
}

/* Student */
if (isset($_POST['student'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $course = $_POST['course_id'];
    $fee = $_POST['fee'];
    $rollno = $_POST['rollno'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $status = $_POST['status'];

    if ($id) {
        $sql = "UPDATE students SET name='$name', course_id='$course',
                fee='$fee', rollno='$rollno', phone='$phone',
                address='$address', dob='$dob', status='$status',
                updated_at=NOW() WHERE id=$id";
    } else {
        $sql = "INSERT INTO students
                (name,course_id,fee,rollno,phone,address,dob,status,created_at)
                VALUES('$name','$course','$fee','$rollno','$phone',
                '$address','$dob','$status',NOW())";
    }

    mysqli_query($conn, $sql);
    header("Location: question31.php?tab=students");
    exit;
}

if (isset($_POST['delete_student'])) {
    mysqli_query($conn, "DELETE FROM students WHERE id=".$_POST['id']);
    header("Location: question31.php?tab=students");
    exit;
}

$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY title");
$students = mysqli_query($conn, "
    SELECT students.*, courses.title AS course_title
    FROM students
    LEFT JOIN courses ON students.course_id=courses.id
    ORDER BY students.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Academic Management System</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 6px; }
    </style>
</head>
<body>

<h2>Academic Management System</h2>

<a href="?tab=courses"><b>[ Manage Courses ]</b></a> |
<a href="?tab=students"><b>[ Manage Students ]</b></a>

<hr>

<?php if ($tab == 'courses'): ?>

<h3>Manage Courses</h3>

<form method="post">
    <input type="hidden" name="course" value="1">
    <input type="hidden" name="id" value="">

    Title:
    <input type="text" name="title" required>

    Duration:
    <input type="text" name="duration" required>

    Status:
    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select>

    <input type="submit" value="Save Course">
</form>

<h3>Course List</h3>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Duration</th>
    <th>Status</th>
    <th>Created At</th>
    <th>Action</th>
</tr>

<?php while ($c = mysqli_fetch_assoc($courses)): ?>
<tr>
    <td><?= $c['id'] ?></td>
    <td><?= htmlspecialchars($c['title']) ?></td>
    <td><?= htmlspecialchars($c['duration']) ?></td>
    <td><?= $c['status'] ?></td>
    <td><?= $c['created_at'] ?></td>
    <td>
        <form method="post" style="display:inline">
            <input type="hidden" name="delete_course" value="1">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <input type="submit" value="Delete"
                   onclick="return confirm('Delete course?')">
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

<?php else: ?>

<h3>Manage Students</h3>

<form method="post">
    <input type="hidden" name="student" value="1">
    <input type="hidden" name="id" value="">

    Name:
    <input type="text" name="name" required>

    Course:
    <select name="course_id" required>
        <option value="">Select Course</option>
        <?php
        mysqli_data_seek($courses, 0);
        while ($c = mysqli_fetch_assoc($courses)):
        ?>
            <option value="<?= $c['id'] ?>">
                <?= htmlspecialchars($c['title']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    Fee:
    <input type="number" name="fee" required>

    Roll No:
    <input type="text" name="rollno" required>

    Phone:
    <input type="text" name="phone" required>

    Address:
    <input type="text" name="address" required>

    DOB:
    <input type="date" name="dob" required>

    Status:
    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select>

    <input type="submit" value="Save Student">
</form>

<h3>Student List</h3>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Roll No</th>
    <th>Fee</th>
    <th>Phone</th>
    <th>Address</th>
    <th>DOB</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($s = mysqli_fetch_assoc($students)): ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td><?= htmlspecialchars($s['course_title'] ?? 'N/A') ?></td>
    <td><?= $s['rollno'] ?></td>
    <td><?= $s['fee'] ?></td>
    <td><?= $s['phone'] ?></td>
    <td><?= $s['address'] ?></td>
    <td><?= $s['dob'] ?></td>
    <td><?= $s['status'] ?></td>
    <td>
        <form method="post" style="display:inline">
            <input type="hidden" name="delete_student" value="1">
            <input type="hidden" name="id" value="<?= $s['id'] ?>">
            <input type="submit" value="Delete"
                   onclick="return confirm('Delete student?')">
        </form>
    </td>
</tr>
<?php endwhile; ?>

</table>

<?php endif; ?>

</body>
</html>
