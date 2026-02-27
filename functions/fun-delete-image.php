<?php
if (isset($_POST["comicName"]) && isset($_POST["imageName"])) {
    $comicName = $_POST["comicName"];
    $imageName = $_POST["imageName"];
    $branchId = $_POST["branchId"];
    
    // Pfad zum Comic-Verzeichnis und zum Bild
    $comicDir = "../data/" . $comicName . "/";
    $imagePath = $comicDir . $imageName;

    // Überprüfen, ob das Bild existiert
    if (file_exists($imagePath)) {
        // Löschen Sie das Bild
        unlink($imagePath);

        // Laden Sie die Comic-Daten aus der JSON-Datei
        $jsonFilePath = $comicDir . "comic_data.json";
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

        // Durchsuchen Sie das Comic-Daten-Array und entfernen Sie das Bild
        foreach ($comicImages as $key => &$image) {
            if ($image["name"] == $imageName) {
                // Bild aus dem Array entfernen
                array_splice($comicImages, $key, 1);
                break;
            }
        }

        foreach ($comicImages as $key => &$image) {
            $image["order"] = $key + 1;
        }

        // Speichern Sie die aktualisierten Comic-Daten in der JSON-Datei
        $jsonContent = json_encode($comicData, JSON_PRETTY_PRINT);
        file_put_contents($jsonFilePath, $jsonContent);

        echo "Bild erfolgreich gelöscht.";
    } else {
        echo "Bild nicht gefunden.";
    }
} else {
    echo "Ungültige Anfrage.";
}
?>
