<?php
require_once '../../front-controller.php';
require_once APP_ROOT . '/functions/story/exportStory.php';

$storyId = $_GET['storyId'] ?? null;

$result = exportStory($storyId);

if (!$result["success"]) {
    http_response_code(404);
}

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $result["filename"] . '"');
header('Content-Length: ' . filesize($result["file"]));

readfile($result["file"]);

unlink($result["file"]);