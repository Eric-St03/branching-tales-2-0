<?php
require_once __DIR__ . '/../../front-controller.php';

function exportStory($storyId) {

    $storyPath = APP_ROOT . "/data/" . $storyId;

    if (!is_dir($storyPath)) {
        return [
            "success" => false,
            "error" => "story_not_found"
        ];
    }

    $tmpZip = sys_get_temp_dir() . "/" . $storyId . ".b-tale";

    $zip = new ZipArchive();

    if ($zip->open($tmpZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        return [
            "success" => false,
            "error" => "zip_creation_failed"
        ];
    }

    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(
            $storyPath,
            RecursiveDirectoryIterator::SKIP_DOTS
        ),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $file) {

        if ($file->isDir()) {
            continue;
        }

        $absolutePath = $file->getRealPath();

        $relativePath = substr(
            $absolutePath,
            strlen($storyPath) + 1
        );

        $zip->addFile($absolutePath, $relativePath);
    }

    $zip->close();

    return [
        "success" => true,
        "file" => $tmpZip,
        "filename" => $storyId . ".b-tale"
    ];
}