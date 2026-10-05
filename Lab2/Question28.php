<?php
$message = "";

if (isset($_POST['upload'])) {
    $file = $_FILES['profile'];

    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmp = $file['tmp_name'];

    $allowedTypes = array("png", "jpg", "jpeg");
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileType, $allowedTypes)) {
        $message = "Only PNG and JPEG files are allowed.";
    } elseif ($fileSize >= 700 * 1024) {
        $message = "File size must be less than 500 KB.";
    } else {
        if (!is_dir("profile_images")) {
            mkdir("profile_images");
        }

        $uploadPath = "profile_images/" . basename($fileName);

        if (move_uploaded_file($fileTmp, $uploadPath)) {
            $message = "Profile image uploaded successfully.";
        } else {
            $message = "Failed to upload profile image.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile Image Upload</title>
</head>
<body>

<h2>Upload Profile Image</h2>

<form method="post" enctype="multipart/form-data">
    Select Profile Image:
    <input type="file" name="profile" accept=".png,.jpg,.jpeg" required>
    <br><br>

    <input type="submit" name="upload" value="Upload Image">
</form>

<p><?php echo $message; ?></p>

</body>
</html>
