<!DOCTYPE html>
<html>
<head><title>Add Vitals</title></head>
<body>
<h2>Enter Patient Vitals</h2>
<form method="POST" action="add_vitals.php">
    <label>Patient:</label><br>
    <select name="patient_id" required>
        <option value="">-- Select Patient --</option>
        <?php
        // Embed a tiny PHP snippet to populate patients (rename file .php if your server doesn't allow PHP in .html)
        // If your WAMP doesn't parse PHP in .html, copy this snippet into a vitals_form.php instead.
        require 'db.php';
        $res = mysqli_query($conn, "SELECT patient_id, patient_name FROM patient ORDER BY patient_name");
        while($p = mysqli_fetch_assoc($res)){
            echo "<option value='{$p['patient_id']}'>".htmlspecialchars($p['patient_name'])."</option>";
        }
        ?>
    </select><br><br>

    <label>Heart Rate (bpm):</label><br><input type="number" name="heart_rate"><br><br>
    <label>Systolic:</label><br><input type="number" name="systolic"><br><br>
    <label>Diastolic:</label><br><input type="number" name="diastolic"><br><br>
    <label>SpO2 (%):</label><br><input type="number" step="0.1" name="spo2"><br><br>
    <label>Temperature (°C):</label><br><input type="number" step="0.1" name="temperature"><br><br>
    <label>Notes:</label><br><input type="text" name="notes"><br><br>

    <button type="submit">Save Vitals</button>
</form>
</body>
</html>
<?php
// Note: The above file should be named vitals_form.php if your server doesn't parse PHP in .html files.
// The form submits to add_vitals.php which would handle the insertion logic.