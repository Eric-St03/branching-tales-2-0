<?php
require_once '../../front-controller.php';
require_once APP_ROOT . '/functions/story/exportStory.php';

$storyId = $_GET['storyId'] ?? null;

$result = exportStory($storyId);

if (!$result["success"]) {
    http_response_code(404);
    echo json_encode($result);
    exit;
}

$file = $result["file"];

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $result["filename"] . '"');
header('Content-Length: ' . filesize($file));

// IMPORTANT: no output before this
readfile($file);

// cleanup ONLY HERE
unlink($file);
exit;