<?php
include "header.php";
include "functions.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        uploadPortfolioFile($_FILES['file']);
        $msg = "File uploaded successfully!";
    } catch (Exception $e) {
        $msg = $e->getMessage();
    }
}
?>

<h2>Upload Portfolio</h2>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="file">
    <br><br>
    <input type="submit" value="Upload">
</form>

<p><?php echo $msg; ?></p>

<?php include "footer.php"; ?>
