<?php
include("../include/inc-generate.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comicName = $_POST["comicName"];
    $uploadDir = "../data/"; // Hier sollte der Pfad zum Speichern der Daten angegeben werden

    $parentJsonFilePath = "../data/comics-list.json";

    if (file_exists($parentJsonFilePath)) {
        // Laden Sie die vorhandene JSON-Datei
        $existingData = json_decode(file_get_contents($parentJsonFilePath), true);
    } else {
        // Erstellen Sie ein leeres Array, wenn die Datei nicht existiert
        $existingData = array();
    }

    // Erstellen einer eindeutigen ID (basierend auf einem Zeitstempel)
    $uniqueID = uniqueID();

    // Verwenden Sie die eindeutige ID im Ordnername
    $folderName = $comicName . "-" . $uniqueID;

    // Erstellen Sie den vollständigen Pfad zum neuen Ordner
    $folderPath = $uploadDir . $folderName . "/";

    // Überprüfen Sie, ob der Ordner erfolgreich erstellt wurde
    if (mkdir($folderPath, 0777, true)) {

        // Fügen Sie Name, Verzeichnis und eindeutige ID zum Parent-Array hinzu
        $existingData[] = array(
            "id" => $uniqueID,
            "name" => $comicName,
            "directory" => $folderName
        );

        // Speichern Sie das aktualisierte Array in der JSON-Datei
        $jsonContent = json_encode($existingData, JSON_PRETTY_PRINT);

        if (file_put_contents($parentJsonFilePath, $jsonContent)) {
            echo "Infos erfolgreich ergänzt";
        } else {
            echo "Fehler beim Speichern der Parent-JSON-Datei.<br>";
        }

        $branchName = $comicName . "-branch-1";

        // JSON-Comic-Daten vorbereiten
        $comicData = array(
            "comicName" => $comicName,
            "imageWidth"=> 960,
            "hexColor" => "#ffffff",
            "fullscreen" => false,
            "public" => false,
            "branches" => array(
                array(
                    "1" => array(
                        "branchName" => $branchName,
                        "images" => array()
                    )
                )
            )
        );

        // Durchlauf der hochgeladenen Bilder und Speichern in den Ordner
        $uploadedFiles = $_FILES["images"];
        $imageOrder = 1; // Starten Sie mit Bild 1

        foreach ($uploadedFiles["tmp_name"] as $key => $tmp_name) {
            $file_name = $uploadedFiles["name"][$key];
            $file_tmp = $tmp_name;

            // Bauen Sie den Pfad zum Speichern der Datei
            $file_path = $folderPath . $file_name;

            // Verschieben Sie die Datei in das Zielpfad
            if (move_uploaded_file($file_tmp, $file_path)) {
                // Füge den Dateinamen zur JSON-Daten hinzu, zusammen mit der Reihenfolge
                $comicData["branches"][0]["1"]["images"][] = array(
                    "name" => $file_name,
                    "order" => $imageOrder
                );

                $imageOrder++; // Inkrementieren Sie die Reihenfolge für das nächste Bild
            }
        }

        // Sortieren Sie die Bilder im ComicData-Array nach der Reihenfolge
        usort($comicData["branches"][0]["1"]["images"], function ($a, $b) {
            return $a["order"] - $b["order"];
        });

        // Erstellen und Speichern der JSON-Datei
        $jsonFileName = "comic_data.json";
        $jsonFilePath = $folderPath . $jsonFileName;

        $jsonContent = json_encode($comicData, JSON_PRETTY_PRINT);

        if (file_put_contents($jsonFilePath, $jsonContent)) {
            echo "Comic wurde erfolgreich erstellt und gespeichert. Ordner: $folderName<br>";
        } else {
            echo "Fehler beim Speichern der JSON-Datei.<br>";
        }
    } else {
        echo "Fehler beim Erstellen des Ordners.<br>";
    }
    header("location: ../edit.php?comic=" . $folderName);
}
?>
