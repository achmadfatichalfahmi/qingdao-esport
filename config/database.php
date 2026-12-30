<?php
function readJson($file) {
    $path = __DIR__ . '/../data/' . $file;
    if (!file_exists($path)) {
        file_put_contents($path, json_encode([]));
    }
    return json_decode(file_get_contents($path), true) ?? [];
}

function writeJson($file, $data) {
    $path = __DIR__ . '/../data/' . $file;
    file_put_contents($path, json_encode(array_values($data), JSON_PRETTY_PRINT));
}