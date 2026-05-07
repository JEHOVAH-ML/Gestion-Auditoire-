<?php
function charger_json($chemin) {
    if (!file_exists($chemin)) return array();
    $contenu = file_get_contents($chemin);
    if (trim($contenu) === "") return array();
    $data = json_decode($contenu, true);
    if ($data === null && json_last_error() !== JSON_ERROR_NONE) return array();
    return $data;
}

function sauvegarder_json($chemin, $data) {
    return file_put_contents($chemin, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}
?>
