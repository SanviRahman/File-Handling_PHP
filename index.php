<!DOCTYPE html>
<html>
<header>
    <link rel="stylesheet" href="index.css">
</header>
<body>
    <div class="upload-container">
        <h2>Upload Your Image</h2>
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <label for="fileToUpload" class="file-input">Choose File</label>
            <input type="file" name="fileToUpload" id="fileToUpload">
            <br>
            <button type="submit" class="btn-upload" name="submit">Upload Image</button>
        </form>
    </div>
</body>

</html>