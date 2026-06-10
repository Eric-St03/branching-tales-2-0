<?php

require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/generateId.php";
require_once APP_ROOT . "/functions/core/deleteDirectory.php";
require_once APP_ROOT . "/functions/storyList/updateStoryList.php";

function importStory($payload, $files) {

    if (
        !isset($files["storyFile"]) ||
        $files["storyFile"]["error"] !== UPLOAD_ERR_OK
    ) {
        return [
            "success" => false,
            "error" => "upload_failed"
        ];
    }

    $file = $files["storyFile"];

    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if ($ext !== "b-tale") {
        return [
            "success" => false,
            "error" => "invalid_extension"
        ];
    }

    $zip = new ZipArchive();

    if ($zip->open($file["tmp_name"]) !== TRUE) {
        return [
            "success" => false,
            "error" => "invalid_zip"
        ];
    }

    // --- check required files ---
    $hasStory = false;
    $hasMeta = false;

    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);

        if (basename($name) === "story_data.json") {
            $hasStory = true;
        }

        if (basename($name) === "branchingtale.json") {
            $hasMeta = true;
        }
    }

    if (!$hasStory || !$hasMeta) {
        $zip->close();
        return [
            "success" => false,
            "error" => "missing_required_files"
        ];
    }

    // --- read metadata ---
    $metaStream = $zip->getStream("branchingtale.json");

    if (!$metaStream) {
        $zip->close();
        return [
            "success" => false,
            "error" => "missing_metadata"
        ];
    }

    $meta = json_decode(stream_get_contents($metaStream), true);
    fclose($metaStream);

    // --- VALIDATION FIXED ---
    if (
        !$meta ||
        ($meta["format"] ?? "") !== "branching-tale"
    ) {
        $zip->close();
        return [
            "success" => false,
            "error" => "invalid_metadata"
        ];
    }

    // version check
    $version = $meta["version"] ?? 1;

    if ($version > 1) {
        $zip->close();
        return [
            "success" => false,
            "error" => "unsupported_version"
        ];
    }

    // --- create new story ---
    $storyId = generateId();
    $storyDir = APP_ROOT . "/data/" . $storyId;

    if (!mkdir($storyDir, 0777, true)) {
        $zip->close();
        return [
            "success" => false,
            "error" => "mkdir_failed"
        ];
    }

    $zip->extractTo($storyDir);
    $zip->close();

    // --- validate story data ---
    $storyFile = $storyDir . "/story_data.json";
    $storyData = json_decode(file_get_contents($storyFile), true);

    if (!isValidStoryData($storyData)) {
        deleteDirectory($storyDir);

        return [
            "success" => false,
            "error" => "invalid_story_data"
        ];
    }

    // overwrite id
    $storyData["storyId"] = $storyId;

    file_put_contents(
        $storyFile,
        json_encode($storyData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );

	updateStoryList($storyId, $storyData["storyName"]);

    return [
        "success" => true,
        "storyId" => $storyId
    ];
}

function isValidStoryData($data) {

    if (!is_array($data)) return false;

    if (!isset($data["branches"]) || !is_array($data["branches"])) {
        return false;
    }

    foreach ($data["branches"] as $branchWrapper) {

        if (!is_array($branchWrapper)) return false;

        foreach ($branchWrapper as $branch) {

            if (!isset($branch["tiles"])) return false;
            if (!is_array($branch["tiles"])) return false;
        }
    }

    return true;
}

function findStoryDataFile($directory) {

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory)
    );

    foreach ($iterator as $file) {

        if (
            !$file->isDir() &&
            $file->getFilename() === "story_data.json"
        ) {
            return $file->getPathname();
        }
    }

    return null;
}