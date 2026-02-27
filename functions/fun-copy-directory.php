<?php

// Function to copy a directory recursively
function copyDirectory($source, $destination) {
    // Check if the source directory exists
    if (!is_dir($source)) {
        return false; // Source directory does not exist
    }

    // Create the destination directory if it does not exist
    if (!is_dir($destination)) {
        mkdir($destination, 0777, true); // Create the directory recursively
    }

    // Scan the source directory for files and directories
    $items = scandir($source);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue; // Skip the current and parent directory entries
        }

        $srcPath = $source . DIRECTORY_SEPARATOR . $item; // Full path of the source item
        $destPath = $destination . DIRECTORY_SEPARATOR . $item; // Full path of the destination item

        if (is_dir($srcPath)) {
            // Recursively copy subdirectories
            copyDirectory($srcPath, $destPath);
        } else {
            // Copy files
            copy($srcPath, $destPath);
        }
    }

    return true; // Copy operation successful
}

?>