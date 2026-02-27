<?php
if (isset($_FILES["newImage"])) {
    $comicName = $_POST["comicName"];
    $uploadDir = "../data/" . $comicName . "/";
    $imageName = $_POST["imageName"];
    $branchId = $_POST["branchId"];

    // Stellen Sie sicher, dass der Upload-Ordner vorhanden ist oder erstellen Sie ihn
    if (file_exists($uploadDir)) {
        // Bestimmen Sie den Dateinamen und den Zielort
        $newImage = isset($_FILES["newImage"]) ? $_FILES["newImage"] : null;
        $imageFileName = $newImage ? $newImage["name"] : null;

        $imageFileName = preg_replace('/[^a-zA-Z0-9_.-]/', '-', $imageFileName);

        $imageFilePath = $newImage ? $uploadDir . $imageFileName : null;

        // Überprüfen, ob die Datei bereits existiert
        if ($newImage && file_exists($imageFilePath)) {
            // Generate a unique filename by appending a timestamp
            $timestamp = substr(md5(time()), 0, 5);
            $imageFileName = $timestamp . '_' . $newImage["name"];
            $imageFilePath = $uploadDir . $imageFileName;
        }

        // Laden Sie die Comic-Daten aus der JSON-Datei
        $jsonFilePath = $uploadDir . "comic_data.json";
        $comicData = json_decode(file_get_contents($jsonFilePath), true);

        $comicImages = [];

        // Loop through branches
        foreach ($comicData['branches'] as &$branch) {
            // Check if the branch ID exists in the current branch
            if (isset($branch[$branchId])) {
                // Get the images for the specified branch
                $comicImages = &$branch[$branchId]['images'];
                break; // Break out of the loop once the branch is found
            }
        }

        // Suchen Sie das Bild in der JSON-Datei
        $foundImage = null;
        foreach ($comicImages as &$image) {
            if ($image["name"] === $imageName) {
                $foundImage = $image;
                break;
            } 
        }

        // get index of image in array
        foreach ($comicImages as $index => &$image) {
            if ($image["name"] == $imageName) {
                $foundImageIndex = $index;
                break;
            }
        }

        // delete old image
        unlink($uploadDir . $imageName);

        // Verschieben Sie das hochgeladene Bild in den Zielordner (nur, wenn es sich um ein normales Bild handelt)
        if ($newImage && move_uploaded_file($newImage["tmp_name"], $imageFilePath)) {
            // Fügen Sie das Hintergrundbild zur gefundenen Image-Definition hinzu
            if ($foundImageIndex !== null) {
                $comicImages[$foundImageIndex]["name"] = $imageFileName;
            }

            // Speichern Sie die aktualisierten Comic-Daten in der JSON-Datei
            file_put_contents($jsonFilePath, json_encode($comicData, JSON_PRETTY_PRINT));

            echo "redirect:edit-image.php?comic=" . $comicName . "&image=" . $imageFileName . "&branch=" . $branchId;

        }
    } else {
        // Only show an error message if it's not a background image
        echo "Fehler beim Hochladen des Bildes.";
    }
} else {
    echo "Ungültige Anfrage.";
}
?>
