<?php
$message = "";

if (isset($_POST['upload'])) {
    $file = $_FILES['cv'];

    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmp = $file['tmp_name'];

    $allowedTypes = array("pdf", "doc", "docx");
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileType, $allowedTypes)) {
        $message = "Only PDF, DOC and DOCX files are allowed.";
    } elseif ($fileSize >= 1024 * 1024) {
        $message = "File size must be less than 1 MB.";
    } else {
        if (!is_dir("uploads")) {
            mkdir("uploads");
        }

        $uploadPath = "uploads/" . basename($fileName);

        if (move_uploaded_file($fileTmp, $uploadPath)) {
            $message = "CV uploaded successfully.";
        } else {
            $message = "Failed to upload CV.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CV Upload</title>
</head>
<body>

<h2>Upload CV</h2>

<form method="post" enctype="multipart/form-data">
    Select CV:
    <input type="file" name="cv" accept=".pdf,.doc,.docx" required>
    <br><br>

    <input type="submit" name="upload" value="Upload CV">
</form>

<p><?php echo $message; ?></p>

</body>
</html>
