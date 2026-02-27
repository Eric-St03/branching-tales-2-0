<?php
if (isset($_GET["comic"])) {
    $comicName = $_GET["comic"];
    $directory = "../data/" . $comicName . "/";

    // load JSON-file
    $jsonFilePath = $directory . "comic_data.json";
    $comicData = json_decode(file_get_contents($jsonFilePath), true);

    $ComicNameShort = $comicData["comicName"];

    // Check if "branches" element exists
    if (!isset($comicData['branches'])) {

        $comicData['branches'] = [];
    } 
    
    // Initialize an array to store branch IDs
    $branchIds = [];

    // Iterate through each branch
    foreach ($comicData['branches'] as $branch) {
        // Get the IDs of branches
        $branchIds = array_merge($branchIds, array_keys($branch));
    }

    // get new id
    $newBranchId = 2;

    if (!empty($branchIds)) {

        // Find the highest ID
        $highestId = max($branchIds);

        $newBranchId = $highestId + 1;

        $branchName = $ComicNameShort . "-branch-" . $newBranchId;
    }

    // Add the new ID to the "branches" element
    $newBranch = [
        $newBranchId => [
            // Your new branch data goes here
            "branchName" => $branchName,
            "images" => [
            ]
        ]
    ];

    $comicData['branches'][] = $newBranch;

    // Output the modified JSON data
    $modifiedJsonData = json_encode($comicData, JSON_PRETTY_PRINT);

    // Save the modified JSON data back to the file
    file_put_contents($jsonFilePath, $modifiedJsonData);
    header("location: ../edit.php?comic=" . $comicName . "&branch=" . $newBranchId);
} else {
    header("location: ../list.php");
}