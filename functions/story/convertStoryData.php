<?php
require_once __DIR__ . '/../../front-controller.php';
require_once APP_ROOT . '/functions/core/generateId.php';

const STORY_IMPORT_VERSION = '1.0';

// Normalize numeric versions without treating 1.10 as 1.1.
function normalizeStoryVersion($version) {
    if (!is_string($version) && !is_int($version) && !is_float($version)) return null;
    $version = (string)$version;
    if (!preg_match('/^\d+(?:\.\d+){0,2}$/D', $version)) return null;
    $parts = array_map('intval', explode('.', $version));
    while (count($parts) < 2) $parts[] = 0;
    if (count($parts) === 3 && $parts[2] === 0) array_pop($parts);
    return implode('.', $parts);
}

// Add future migration steps here: source => [destination, function].
function storyMigrationSteps() {
    return [
        '0.0' => ['1.0', 'convertLegacyComicData'],
    ];
}

function canConvertStoryVersion($version) {
    $version = normalizeStoryVersion($version);
    $steps = storyMigrationSteps();
    while ($version !== null && version_compare($version, STORY_IMPORT_VERSION, '<')) {
        if (!isset($steps[$version])) return false;
        $next = normalizeStoryVersion($steps[$version][0]);
        if ($next === null || !version_compare($next, $version, '>')) return false;
        $version = $next;
    }
    return $version === STORY_IMPORT_VERSION;
}

function convertStoryData($data, $sourceVersion, $legacyComicName = null) {
    $version = normalizeStoryVersion($sourceVersion);
    if (!canConvertStoryVersion($version)) throw new InvalidArgumentException('unsupported_version');
    if (!is_array($data)) throw new InvalidArgumentException('invalid_story_data');
    $steps = storyMigrationSteps();
    while ($version !== STORY_IMPORT_VERSION) {
        [$next, $convert] = $steps[$version];
        $data = $convert($data, $legacyComicName);
        $version = normalizeStoryVersion($next);
    }
    return $data;
}

function convertLegacyComicData($comic, $legacyComicName = null) {
    if (!isset($comic['comicName'], $comic['branches']) || !is_string($comic['comicName']) || !is_array($comic['branches'])) {
        throw new InvalidArgumentException('invalid_comic_data');
    }
    $used = [];
    $newId = function () use (&$used) {
        do { $id = generateId(); } while (isset($used[$id]) || ctype_digit($id));
        $used[$id] = true;
        return $id;
    };
    $branchIds = [];
    foreach ($comic['branches'] as $wrapper) {
        if (!is_array($wrapper) || count($wrapper) !== 1) throw new InvalidArgumentException('invalid_branch');
        $oldId = (string)array_key_first($wrapper);
        if (isset($branchIds[$oldId])) throw new InvalidArgumentException('duplicate_branch');
        $branchIds[$oldId] = $newId();
    }
    $story = [
        'storyId' => '', // Assigned by importStory after conversion.
        'storyName' => $comic['comicName'],
        'storyVisibility' => ($comic['public'] ?? '') === 'on' ? 'public' : 'private',
        'branches' => [],
    ];
    foreach ($comic['branches'] as $wrapper) {
        $oldId = array_key_first($wrapper);
        $old = $wrapper[$oldId];
        if (!is_array($old) || !isset($old['images']) || !is_array($old['images'])) throw new InvalidArgumentException('invalid_branch');
        $branch = [
            'branchName' => $old['branchName'] ?? 'untitled-branch',
            'branchOrientation' => ($comic['verticaly'] ?? '') === 'on' ? 'horizontal' : 'vertical',
            'branchFullscreen' => ($comic['fullscreen'] ?? '') === 'on',
            'branchTileSize' => (int)($comic['imageWidth'] ?? 960),
            'branchBackground' => $comic['hexColor'] ?? '#000000',
            'tiles' => [],
        ];
        $images = $old['images'];
        usort($images, function ($a, $b) { return ($a['order'] ?? 0) <=> ($b['order'] ?? 0); });
        foreach ($images as $image) {
            if (!is_array($image) || empty($image['name']) || !is_string($image['name'])) throw new InvalidArgumentException('invalid_image');
            $tileId = $newId();
            $tile = [
                'tileName' => pathinfo($image['name'], PATHINFO_FILENAME),
                'tileContainer' => 'branch',
                'tileType' => 'canvas',
                'tileAspectRatio' => 'auto',
                'objects' => [],
                'links' => [],
            ];
            // Array order is the layer order: background first.
            foreach ([$image['background'] ?? '', $image['name']] as $name) {
                if ($name === '') continue;
                if (!is_string($name)) throw new InvalidArgumentException('invalid_object_name');
                $type = strtolower(pathinfo($name, PATHINFO_EXTENSION)) === 'json' ? 'animation' : 'image';
                $object = [
                    'objectName' => $name, 'objectType' => $type,
                    'tileFullscreen' => true, 'size' => 100, 'left' => 0, 'top' => 0,
                ];
                if ($type === 'animation') $object['playmode'] = 'visible';
                $tile['objects'][] = [$newId() => $object];
            }
            $links = $image['links'] ?? [];
            if (!is_array($links)) throw new InvalidArgumentException('invalid_links');
            usort($links, function ($a, $b) { return ($a['index'] ?? 0) <=> ($b['index'] ?? 0); });
            foreach ($links as $link) {
                if (!isset($link['link']) || !is_string($link['link'])) throw new InvalidArgumentException('invalid_link');
                $content = $link['link'];
                $type = 'url';
                $parts = parse_url($content);
                if ($parts !== false && !isset($parts['host']) && !isset($parts['scheme']) && basename($parts['path'] ?? '') === 'view.php') {
                    parse_str($parts['query'] ?? '', $query);
                    $targetComic = $query['comic'] ?? null;
                    $targetBranch = $query['branch'] ?? null;
                    $sameComic = is_string($targetComic) && ($targetComic === $legacyComicName || $targetComic === $comic['comicName'] || (preg_match('/^' . preg_quote($comic['comicName'], '/') . '-[a-f0-9]+$/iD', $targetComic)));
                    if ($sameComic && is_scalar($targetBranch)) {
                        if (!isset($branchIds[(string)$targetBranch])) throw new InvalidArgumentException('unknown_branch_link');
                        $type = 'branch';
                        $content = $branchIds[(string)$targetBranch];
                    }
                }
                $converted = [
                    'linkType' => $type, 'linkContent' => $content,
                    'linkText' => '', 'linkTarget' => $link['target'] ?? '_self',
                    'tileFullscreen' => false,
                ];
                foreach (['width', 'height', 'left', 'top'] as $key) {
                    if (!isset($link[$key]) || !is_numeric($link[$key])) throw new InvalidArgumentException('invalid_link_geometry');
                    $converted[$key] = (float)$link[$key];
                }
                $tile['links'][] = [$newId() => $converted];
            }
            $branch['tiles'][] = [$tileId => $tile];
        }
        $story['branches'][] = [$branchIds[$oldId] => $branch];
    }
    return $story;
}
