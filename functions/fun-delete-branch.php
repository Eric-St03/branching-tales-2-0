<?php
if (isset($_POST["comicName"]) && isset($_POST["branchId"])) {
    $comicName = $_POST["comicName"];
    $branchId = $_POST["branchId"];

    // Path to the comic directory
    $comicDir = "../data/" . $comicName . "/";

    // Load comic data from the JSON file
    $jsonFilePath = $comicDir . "comic_data.json";
    $comicData = json_decode(file_get_contents($jsonFilePath), true);

    $branchDeleted = false;

    if (count($comicData['branches']) > 1) {
        // Search for the branch and delete it
    foreach ($comicData['branches'] as $key => $branch) {
        if (isset($branch[$branchId])) {
            // Delete images associated with this branch
            foreach ($branch[$branchId]['images'] as $image) {
                $imagePath = $comicDir . $image['name'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            // Remove the branch
            unset($comicData['branches'][$key][$branchId]);
            // If the branch is the last one in the array, re-index the array
            if (empty($comicData['branches'][$key])) {
                unset($comicData['branches'][$key]);
                $comicData['branches'] = array_values($comicData['branches']);
            }
            $branchDeleted = true;
            break;
        }
    }

    if ($branchDeleted) {
        // Remove links to this branch in other branches
        foreach ($comicData['branches'] as &$branch) {
            foreach ($branch as &$branchData) {
                foreach ($branchData['images'] as &$image) {
                    if (isset($image['links'])) {
                        foreach ($image['links'] as $linkKey => $link) {
                            if (strpos($link['link'], "branch={$branchId}") !== false) {
                                // Remove the link
                                unset($image['links'][$linkKey]);
                            }
                        }
                    }
                }
            }
        }

        // Save the updated comic data to the JSON file
        $jsonContent = json_encode($comicData, JSON_PRETTY_PRINT);
        file_put_contents($jsonFilePath, $jsonContent);

        echo "Branch successfully deleted.";
    } else {
        echo "Last branch.";
    }

    
    } else {
        echo "Branch not found.";
    }
} else {
    echo "Invalid request.";
}
?>
