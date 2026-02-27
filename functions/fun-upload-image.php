<?php
if (isset($_POST["comicName"]) && isset($_FILES["newImage"])) {

    $expectedVariables = array('comicName', 'branchId');

    // Check if all expected variables are present
    if (count($_POST) !== count($expectedVariables) || array_diff_key($_POST, array_flip($expectedVariables))) {
        echo "Invalid request. Unexpected or missing variables.";
    } else {
        $comicName = $_POST["comicName"];
        $uploadDir = "../data/" . $comicName . "/";
        $newImage = $_FILES["newImage"];
        $branchId = $_POST["branchId"];

        // Stellen Sie sicher, dass der Upload-Ordner vorhanden ist oder erstellen Sie ihn
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

    
        $imageFileName = $newImage["name"];

        // remove special characters
        $imageFileName = preg_replace('/[^a-zA-Z0-9_.-]/', '-', $imageFileName);

        $imageFilePath = $uploadDir . $imageFileName;

        // Überprüfen, ob die Datei bereits existiert
        if (file_exists($imageFilePath)) {
            // Generate a unique filename by appending a timestamp
            $timestamp = substr(md5(time()),0,5);
            $imageFileName = $timestamp . '_' . $newImage["name"];
            $imageFilePath = $uploadDir . $imageFileName;

            echo "Eine Datei mit dem Namen existiert bereits. Die Datei wurde umbenannt zu: $imageFileName";
        }

        // Verschieben Sie das hochgeladene Bild in den Zielordner
        if (move_uploaded_file($newImage["tmp_name"], $imageFilePath)) {
            // Laden Sie die Comic-Daten aus der JSON-Datei
            $jsonFilePath = $uploadDir . "comic_data.json";
            $comicData = json_decode(file_get_contents($jsonFilePath), true);

            // Loop through branches
            foreach ($comicData['branches'] as &$branch) {
                // Check if the branch ID exists in the current branch
                if (isset($branch[$branchId])) {
                    // Get the images for the specified branch
                    $comicImages = &$branch[$branchId]['images'];
                    break; // Break out of the loop once the branch is found
                }
            }

            // Erstellen Sie ein neues Bild-Array
            $newImage = array(
                "name" => $imageFileName,
                "order" => count($comicImages) + 1 // Neues Bild erhält die nächste Nummer
            );

            // Fügen Sie das neue Bild zum Comic-Daten-Array hinzu
            $comicImages[] = $newImage;

            // Speichern Sie die aktualisierten Comic-Daten in der JSON-Datei
            $jsonContent = json_encode($comicData, JSON_PRETTY_PRINT);
            file_put_contents($jsonFilePath, $jsonContent);

            echo "Bild erfolgreich hochgeladen.";
        } else {
            echo "Fehler beim Hochladen des Bildes.";
        }
    }

    
} else {
    echo "Ungültige Anfrage.";
}
?>
