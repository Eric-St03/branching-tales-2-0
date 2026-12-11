<?php

require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/generateId.php";
require_once APP_ROOT . "/functions/core/deleteDirectory.php";
require_once APP_ROOT . "/functions/storyList/updateStoryList.php";

require_once APP_ROOT . "/functions/story/convertStoryData.php";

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

    if (!in_array($ext, ["b-tale", "zip"], true)) {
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

    // --- detect archive format ---
    $hasStory = false;
    $hasComic = false;
    $hasMeta = false;

    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = basename($zip->getNameIndex($i));
        if ($name === "story_data.json") $hasStory = true;
        if ($name === "comic_data.json") $hasComic = true;
        if ($name === "branchingtale.json") $hasMeta = true;
    }

    // Current story data takes precedence if both files exist.
    $legacy = !$hasStory && $hasComic;
    $error = null;
    if ($legacy && !$hasMeta) {
        $version = "0.0";
    } elseif (!$hasStory || !$hasMeta) {
        $error = "missing_required_files";
    } else {
        $metaStream = $zip->getStream("branchingtale.json");
        if (!$metaStream) {
            $error = "missing_metadata";
        } else {
            $meta = json_decode(stream_get_contents($metaStream), true);
            fclose($metaStream);
            if (!is_array($meta) || ($meta["format"] ?? "") !== "branching-tale") {
                $error = "invalid_metadata";
            } else {
                $version = normalizeStoryVersion($meta["version"] ?? null);
                if ($version === null || $version === "0.0") $error = "invalid_metadata";
            }
        }
    }

    // Reject newer versions and older versions without a migration path.
    if ($error === null && (!canConvertStoryVersion($version) || version_compare($version, STORY_IMPORT_VERSION, ">"))) {
        $error = "unsupported_version";
    }
    if ($error !== null) {
        $zip->close();
        return ["success" => false, "error" => $error];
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

    $extracted = $zip->extractTo($storyDir);
    $zip->close();
    if (!$extracted) {
        deleteDirectory($storyDir);
        return ["success" => false, "error" => "extraction_failed"];
    }

    // --- validate story data ---
    $storyFile = $storyDir . "/story_data.json";
    $sourceFile = $legacy ? $storyDir . "/comic_data.json" : $storyFile;
    $storyData = is_file($sourceFile) ? json_decode(file_get_contents($sourceFile), true) : null;

    if ($version !== STORY_IMPORT_VERSION) {
        try {
            $storyData = convertStoryData($storyData, $version, pathinfo($file["name"], PATHINFO_FILENAME));
        } catch (Throwable $e) {
            deleteDirectory($storyDir);
            return ["success" => false, "error" => "conversion_failed"];
        }
    }

    if (!isValidStoryData($storyData)) {
        deleteDirectory($storyDir);

        return [
            "success" => false,
            "error" => "invalid_story_data"
        ];
    }

    // overwrite id
    $storyData["storyId"] = $storyId;

    $encoded = json_encode($storyData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($encoded === false || file_put_contents($storyFile, $encoded) === false) {
        deleteDirectory($storyDir);
        return ["success" => false, "error" => "save_failed"];
    }

    // Export creates fresh metadata; don't retain stale archive metadata.
    if ($version !== STORY_IMPORT_VERSION) {
        foreach (["comic_data.json", "branchingtale.json"] as $obsolete) {
            $path = $storyDir . "/" . $obsolete;
            if (is_file($path) && !unlink($path)) {
                deleteDirectory($storyDir);
                return ["success" => false, "error" => "conversion_cleanup_failed"];
            }
        }
    }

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