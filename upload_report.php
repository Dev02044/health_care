<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "health_care");

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['report_file'])) {

    $patient_id = $_POST['patient_id'];

    // Directory to save files
    $targetDir = "uploads/reports/";

    // Ensure directory exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Generate unique filename
    $fileName = time() . "_" . basename($_FILES["report_file"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    // Allowed file types
    $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowedTypes)) {
        die("Invalid file format. Allowed: PDF, JPG, PNG.");
    }

    // Move uploaded file
    if (move_uploaded_file($_FILES["report_file"]["tmp_name"], $targetFilePath)) {

        // Insert into database
        $sql = "INSERT INTO medical_reports (patient_id, file_path, uploaded_at)
                VALUES ('$patient_id', '$targetFilePath', NOW())";

        if ($conn->query($sql) === TRUE) {
            echo "Report uploaded and saved successfully.";
        } else {
            echo "Database error: " . $conn->error;
        }

    } else {
        echo "Failed to upload file.";
    }
}
?>

<!-- Simple Upload Form -->
<form action="upload_report.php" method="post" enctype="multipart/form-data">
    Patient ID: <input type="number" name="patient_id" required><br><br>
    Select Report File: <input type="file" name="report_file" required><br><br>
    <button type="submit">Upload Report</button>
</form>
