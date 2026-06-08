<?php
require_once __DIR__ . '/../../front-controller.php';

function saveMarkdownObject($storyId, $objectId, $markdown, $objectName = false) {

    $uploadDir = APP_ROOT . "/data/$storyId/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if ($objectName) {
       $filename = $objectName;
    } else {
        $filename = "text-" . $objectId . ".md";
    }


    file_put_contents(
        $uploadDir . $filename,
        $markdown
    );

    return [
        "objectName" => $filename,
        "objectType" => "text"
    ];
}