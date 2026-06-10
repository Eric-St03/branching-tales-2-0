<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . '/functions/story/getStoryData.php';

function exportStory($storyId) {

    if (!$storyId) {
        return [
            "success" => false,
            "error" => "missing_story_id"
        ];
    }

    $storyData = getStoryData($storyId);

    if (!$storyData) {
        return [
            "success" => false,
            "error" => "story_not_found"
        ];
    }

    $dataDir = APP_ROOT . "/data/" . $storyId;
    if (!is_dir($dataDir)) {
        return [
            "success" => false,
            "error" => "data_folder_missing"
        ];
    }

    $zipName = $storyId . ".b-tale";
    $zipPath = sys_get_temp_dir() . "/" . $zipName;

    $zip = new ZipArchive();

    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        return [
            "success" => false,
            "error" => "zip_creation_failed"
        ];
    }

    // 1. Add story data (core file)
    $storyJsonPath = $dataDir . "/story_data.json";
    if (file_exists($storyJsonPath)) {
        $zip->addFile($storyJsonPath, "story_data.json");
    }

    // 2. Add all other files (objects, images, etc.)
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dataDir),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $file) {

        if ($file->isDir()) continue;

        $filePath = $file->getRealPath();

        // skip story_data.json because already added
        if (basename($filePath) === "story_data.json") continue;

        // keep folder structure inside zip
        $relativePath = substr($filePath, strlen($dataDir) + 1);

        $zip->addFile($filePath, $relativePath);
    }

	$meta = [
		"format" => "branching-tale",
		"version" => "1.0",
		"exportedAt" => date("c"),
		"storyId" => $storyId,
		"stats" => [
			"branchCount" => count($storyData["branches"] ?? []),
		]
	];
	
	$metaJson = json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
	
	// write into temp file first
	$metaPath = $dataDir . "/branchingtale.json.temp";
	file_put_contents($metaPath, $metaJson);
	
	// add to zip
	$zip->addFile($metaPath, "branchingtale.json");

    $zip->close();

	if (file_exists($metaPath)) {
		unlink($metaPath);
	}

    return [
        "success" => true,
        "file" => $zipPath,
        "filename" => $zipName
    ];
}