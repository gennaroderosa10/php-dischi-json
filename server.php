<?php
require_once 'functions.php';

if (isset($_POST['add-disco'])) {
    $nuovoDisco = [
        'titolo' => $_POST['titolo'] ?? '',
        'artista' => $_POST['artista'] ?? '',
        'url_cover' => 'https://via.placeholder.com/300x300/007bff/ffffff?text=' . urlencode($_POST['titolo']),
        'anno' => (int)($_POST['anno'] ?? 0),
        'genere' => $_POST['genere'] ?? ''
    ];

    $dischi = getDischi();
    $dischi[] = $nuovoDisco;

    $jsonUpdated = json_encode($dischi, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    file_put_contents('dischi.json', $jsonUpdated);
}

header('Location: ./index.php');
exit;
