<?php
require_once __DIR__ . '/../../front-controller.php';

function getVideoId($url) {

    $url = trim($url);

    // Direct YouTube video ID
    if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
        return $url;
    }

    $parts = parse_url($url);

    if (!$parts || !isset($parts["host"])) {
        return null;
    }

    $host = strtolower($parts["host"]);
    $path = trim($parts["path"] ?? "", "/");

    $videoId = null;

    // Short YouTube URL
    if ($host === "youtu.be") {

        $videoId = explode("/", $path)[0];

    } elseif (in_array($host, [
        "youtube.com",
        "www.youtube.com",
        "m.youtube.com",
        "youtube-nocookie.com",
        "www.youtube-nocookie.com"
    ], true)) {

        // Standard watch URL
        if ($path === "watch") {

            parse_str($parts["query"] ?? "", $query);
            $videoId = $query["v"] ?? null;

        } else {

            $segments = explode("/", $path);

            // Embed, Shorts and live URLs
            if (in_array($segments[0], [
                "embed",
                "shorts",
                "live"
            ], true)) {

                $videoId = $segments[1] ?? null;
            }
        }
    }

    // Validate YouTube ID
    if (
        !is_string($videoId) ||
        !preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)
    ) {
        return null;
    }

    return $videoId;
}
