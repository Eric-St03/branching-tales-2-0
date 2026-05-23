<?php
require_once __DIR__ . '/../../front-controller.php';

require_once APP_ROOT . "/functions/core/generateId.php";

function saveMarkdownObject($storyId, $markdown) {

    $uploadDir = APP_ROOT . "/data/$storyId/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $filename = "text-" . generateId() . ".md";

    file_put_contents(
        $uploadDir . $filename,
        $markdown
    );

    return [
        "objectName" => $filename,
        "objectType" => "text"
    ];
}