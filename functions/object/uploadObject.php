<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/generateId.php";

function uploadObjects($storyId, $files) {

    $uploadDir = APP_ROOT . "/data/$storyId/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uploaded = [];

    foreach ($files as $file) {

        if ($file["error"] !== UPLOAD_ERR_OK) {
            continue;
        }

        $originalName = $file["name"];

        // sanitize filename
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '-', $originalName);

        $pathInfo = pathinfo($safeName);

        $filename = $pathInfo["filename"];
        $extension = strtolower($pathInfo["extension"] ?? "");

        // prevent duplicates
        $finalName = $safeName;
        $counter = 1;

        while (file_exists($uploadDir . $finalName)) {

            $finalName =
                $filename .
                "_" .
                $counter .
                "." .
                $extension;

            $counter++;
        }

        $targetPath = $uploadDir . $finalName;

        if (!move_uploaded_file($file["tmp_name"], $targetPath)) {
            continue;
        }

        $type = detectObjectType($extension);
        $objectId = generateId();

        $uploaded[] = [
            $objectId => [
                "objectName" => $finalName,
                "objectType" => $type
            ]
        ];
    }

    return $uploaded;
}


function detectObjectType($extension) {

    $imageExtensions = ["jpg", "jpeg", "png", "webp", "gif", "svg"];
    $animationExtensions = ["json"];
    $videoExtensions = ["mp4", "webm"];
    $audioExtensions = ["mp3", "wav", "ogg"];

    if (in_array($extension, $imageExtensions)) {
        return "image";
    }

    if (in_array($extension, $animationExtensions)) {
        return "animation";
    }

    if (in_array($extension, $videoExtensions)) {
        return "video";
    }

    if (in_array($extension, $audioExtensions)) {
        return "audio";
    }

    return "file";
}


function normalizeFilesArray($files) {

    $normalized = [];

    // multiple files
    if (is_array($files["name"])) {

        foreach ($files["name"] as $key => $name) {

            $normalized[] = [
                "name" => $name,
                "type" => $files["type"][$key],
                "tmp_name" => $files["tmp_name"][$key],
                "error" => $files["error"][$key],
                "size" => $files["size"][$key]
            ];
        }

    // single file
    } else {

        $normalized[] = $files;
    }

    return $normalized;
}