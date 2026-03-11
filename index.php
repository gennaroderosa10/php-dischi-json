<?php
require_once './functions.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Dischi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid">
        <h1 class="my-4">DISCHI</h1>
        <hr>


        <div class="mb-4 p-3 bg-light rounded">
            <h3>Aggiungi Disco</h3>
            <form action="server.php" method="POST">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <input type="text" class="form-control" name="titolo" placeholder="Titolo" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <input type="text" class="form-control" name="artista" placeholder="Artista" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="number" class="form-control" name="anno" placeholder="Anno" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <input type="text" class="form-control" name="genere" placeholder="Genere" required>
                    </div>
                    <div class="col-md-1 mb-2">
                        <button type="submit" name="add-disco" class="btn btn-primary w-100">Aggiungi</button>
                    </div>
                </div>
            </form>
        </div>


        <div class="row">
            <?php foreach (getDischi() as $disco): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="<?= $disco['url_cover'] ?>" class="card-img-top" alt="<?= $disco['titolo'] ?>" style="height: 250px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($disco['titolo']) ?></h5>
                            <p class="card-text"><strong>Artista:</strong> <?= htmlspecialchars($disco['artista']) ?></p>
                            <p class="card-text"><strong>Anno:</strong> <?= $disco['anno'] ?></p>
                            <p class="card-text"><strong>Genere:</strong> <span class="badge bg-secondary"><?= htmlspecialchars($disco['genere']) ?></span></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>