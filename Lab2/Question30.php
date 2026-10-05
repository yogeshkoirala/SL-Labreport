<?php
$conn = mysqli_connect("localhost", "root", "", "php_lab");

if (!$conn) die("Database connection failed");

$message = "";
$edit = null;

if (isset($_POST["save"])) {
    $name = $_POST["name"];
    $rank = $_POST["rank"];
    $status = $_POST["status"];
    $image = $_FILES["image"]["name"] ?? "";

    if ($name && $rank && $status) {
        if ($image)
            move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/".$image);

        $sql = "INSERT INTO records
        (name,rank,status,image,created_by,updated_by,created_at,updated_at)
        VALUES ('$name','$rank','$status','$image','admin','admin',NOW(),NOW())";

        $message = mysqli_query($conn,$sql) ?
            "Record stored successfully." : "Error storing record.";
    } else $message = "Please fill all required fields.";
}

if (isset($_GET["delete"])) {
    mysqli_query($conn,"DELETE FROM records WHERE id=".$_GET["delete"]);
    $message = "Record deleted successfully.";
}

if (isset($_GET["edit"])) {
    $r = mysqli_query($conn,"SELECT * FROM records WHERE id=".$_GET["edit"]);
    $edit = mysqli_fetch_assoc($r);
}

if (isset($_POST["update"])) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $rank = $_POST["rank"];
    $status = $_POST["status"];
    $image = $_FILES["image"]["name"] ?? "";

    if ($name && $rank && $status) {
        if ($image) {
            move_uploaded_file($_FILES["image"]["tmp_name"],"uploads/".$image);
            $img = ", image='$image'";
        } else $img = "";

        $sql = "UPDATE records SET name='$name',rank='$rank',
        status='$status'$img,updated_by='admin',updated_at=NOW()
        WHERE id=$id";

        $message = mysqli_query($conn,$sql) ?
            "Record updated successfully." : "Error updating record.";
        $edit = null;
    } else $message = "Please fill all required fields.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Question 35</title>
</head>
<body>

<h2>Validate, Store, Update and Delete Records</h2>
<p><?php echo $message; ?></p>

<form method="post" enctype="multipart/form-data">

    <?php if ($edit) echo "<input type='hidden' name='id' value='{$edit["id"]}'>"; ?>

    Name:
    <input type="text" name="name" value="<?php echo $edit["name"] ?? ""; ?>" required>
    <br><br>

    Rank:
    <input type="text" name="rank" value="<?php echo $edit["rank"] ?? ""; ?>" required>
    <br><br>

    Status:
    <select name="status" required>
        <option value="">Select Status</option>
        <option value="Active" <?php if(($edit["status"] ?? "")=="Active") echo "selected"; ?>>Active</option>
        <option value="Inactive" <?php if(($edit["status"] ?? "")=="Inactive") echo "selected"; ?>>Inactive</option>
    </select>
    <br><br>

    Image:
    <input type="file" name="image">
    <br><br>

    <input type="submit" name="<?php echo $edit ? 'update' : 'save'; ?>"
           value="<?php echo $edit ? 'Update' : 'Save'; ?>">

</form>

<h2>Records List</h2>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Rank</th>
    <th>Status</th>
    <th>Image</th>
    <th>Created By</th>
    <th>Updated By</th>
    <th>Created At</th>
    <th>Updated At</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM records ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row["id"]}</td>
        <td>{$row["name"]}</td>
        <td>{$row["rank"]}</td>
        <td>{$row["status"]}</td>
        <td>{$row["image"]}</td>
        <td>{$row["created_by"]}</td>
        <td>{$row["updated_by"]}</td>
        <td>{$row["created_at"]}</td>
        <td>{$row["updated_at"]}</td>
        <td>
            <a href='?edit={$row["id"]}'>Edit</a> |
            <a href='?delete={$row["id"]}'
               onclick='return confirm(\"Are you sure?\")'>Delete</a>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>
