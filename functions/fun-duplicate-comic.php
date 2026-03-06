<?php
include("../include/inc-generate.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['comicName'])) {
    $oldComic = $_POST['comicName'];
    $uploadDir = "../data/";

    include "fun-copy-directory.php";
    
    if (is_dir($uploadDir . $oldComic)) {
        
        // Separate comicName and oldId from the file name
        if (preg_match('/^(.+)-([a-f0-9]{8})$/', $oldComic, $matches)) {
            $comicName = $matches[1];
            $oldId = $matches[2];
        } else {
            die("Invalid file name format.");
        }

        // Generate unique ID for the new comic
        $newId = uniqueID();
        
        // Full path to old folder
        $oldFolderPath = $uploadDir . $oldComic . "/";

        // Construct new folder name without oldId
        $folderName = $comicName . "-" . $newId;

        // Full path to new folder
        $newFolderPath = $uploadDir . $folderName . "/";

        // Copy the old directory to the new directory
        if (copyDirectory($oldFolderPath, $newFolderPath)) {
            // Find and update comic_data.json with new ID
            $jsonFilePath = $newFolderPath . "comic_data.json";
            if (file_exists($jsonFilePath)) {
                // Read JSON file content
                $jsonContent = file_get_contents($jsonFilePath);

                // Replace old comicName-oldId with new folderName in the JSON content
                $updatedJsonContent = str_replace($oldComic, $folderName, $jsonContent);

                // Save updated JSON content back to the file
                if (!file_put_contents($jsonFilePath, $updatedJsonContent)) {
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
                    echo "success";
                } else {
					echo "Failed to update parent JSON file.<br>";
                }
				exit;
            } else {
                echo "Failed to find comic_data.json in the imported folder.<br>";
            }
        } else {
            echo "Failed to copy directory from $oldFolderPath to $newFolderPath.<br>";
        }
    }
}

?>
