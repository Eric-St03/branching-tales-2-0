<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $comicName = $_POST["comicName"];
    $branchId = $_POST["branchId"];

    $jsonFilePath = "../data/" . $comicName . "/comic_data.json";

    if (file_exists($jsonFilePath)) {
        if (isset($_POST["branchName"])) {
            $newBranchName = htmlspecialchars($_POST["branchName"]);
    
            // remove special characters
            $newBranchName = preg_replace('/[^a-zA-Z0-9_.-]/', '-', $newBranchName);
    
            // Pfad zur JSON-Datei erstellen
            $jsonFilePath = "../data/$comicName/comic_data.json";
    
            // JSON-Datei laden
            $comicData = json_decode(file_get_contents($jsonFilePath), true);

            $comicData["verticaly"] = htmlspecialchars(isset($_POST["verticaly"]) ? $_POST["verticaly"] : false);
    
            // Loop through branches
            foreach ($comicData['branches'] as &$branch) {
                // Check if the branch ID exists in the current branch
                if (isset($branch[$branchId])) {
                    // save new branche name
                    $branchName = &$branch[$branchId]['branchName'];
                    $branchName = $newBranchName;
                    break; // Break out of the loop once the branch is found
                }
            }
        }

        file_put_contents($jsonFilePath, json_encode($comicData, JSON_PRETTY_PRINT));
        header("location: " . $_SERVER["HTTP_REFERER"]);
        }
    } else {
        echo "JSON-Datei nicht gefunden.<br>";
        echo $comicName;
}
?>
