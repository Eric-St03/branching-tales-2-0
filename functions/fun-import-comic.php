<?php
include("../include/inc-generate.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES['zipFile'])) {
    $uploadDir = "../data/";

    // Handle uploaded ZIP file
    $zipFile = $_FILES['zipFile'];

    // Validate and sanitize file name
    $zipFileName = $zipFile['name'];
    $zipFileName = filter_var($zipFileName, FILTER_SANITIZE_STRING); // Sanitize the file name

    // Remove .zip extension from the filename
    $baseName = pathinfo($zipFileName, PATHINFO_FILENAME);

    // Separate comicName and oldId from the file name
    if (preg_match('/^(.+)-([a-f0-9]{8})$/', $baseName, $matches)) {
        $comicName = $matches[1];
        $oldId = $matches[2];
    } else {
        die("Invalid file name format.");
    }

    // Generate unique ID for the new comic
    $newId = uniqueID();

    // Construct new folder name without oldId
    $folderName = $comicName . "-" . $newId;

    // Full path to new folder
    $folderPath = $uploadDir . $folderName . "/";

    // Create the directory to store extracted files
    if (!mkdir($folderPath, 0777, true)) {
        die("Failed to create directory");
    }

    // Move uploaded ZIP file to the new folder
    $zipFilePath = $folderPath . $baseName;

    if (!move_uploaded_file($zipFile['tmp_name'], $zipFilePath)) {
        die("Failed to move uploaded file");
    }

    // Unzip the uploaded file
    $zip = new ZipArchive;
    if ($zip->open($zipFilePath) === TRUE) {
        $zip->extractTo($folderPath);
        $zip->close();
    } else {
        die("Failed to unzip the file");
    }

    // Remove the uploaded ZIP file after extraction
    unlink($zipFilePath);

    // Find and update comic_data.json with new ID
    $jsonFilePath = $folderPath . "comic_data.json";
    if (file_exists($jsonFilePath)) {
        // Read JSON file content
        $jsonContent = file_get_contents($jsonFilePath);

        // Replace old comicName-oldId with new folderName in the JSON content
        $updatedJsonContent = str_replace($baseName, $folderName, $jsonContent);

        // Save updated JSON content back to the file
        if (file_put_contents($jsonFilePath, $updatedJsonContent)) {
            echo "Links updated in comic_data.json.<br>";
        } else {
            echo "Failed to update links in comic_data.json.<br>";
        }

        // Update parent JSON file with new comic details
        $parentJsonFilePath = "../data/comics-list.json";
        $parentData = json_decode(file_get_contents($parentJsonFilePath), true);

        // Check if JSON decoding was successful for parent file
        if ($parentData === null) {
            die("Failed to decode parent JSON file");
        }

        // Add new comic details to parent JSON
        $parentData[] = array(
            "id" => $newId,
            "name" => $comicName,
            "directory" => $folderName
        );

        // Save updated parent JSON file
        if (file_put_contents($parentJsonFilePath, json_encode($parentData, JSON_PRETTY_PRINT))) {
            echo "Comic successfully imported. Folder: $folderName<br>";
        } else {
            echo "Failed to update parent JSON file.<br>";
        }

        // Redirect to edit page for the imported comic
        header("Location: ../edit.php?comic=" . $folderName);
        exit;
    } else {
        echo "Failed to find comic_data.json in the imported folder.<br>";
    }
}
?>
