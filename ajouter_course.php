
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAPIDO - Ajouter une Course</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold"> Ajouter une nouvelle Course</h4>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Course ajoutée avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Une erreur est survenue. Veuillez réessayer.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'ajout -->
        <form action="tr_ajouter_course.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="point_depart" class="form-label fw-bold">Point de Départ</label>
                <input type="text" id="point_depart" class="form-control" name="point_depart" placeholder="Ex: Cotonou" required>
            </div>
            <div class="mb-3">
                <label for="point_arrive" class="form-label fw-bold">Point d'Arrivée</label>
                <input type="text" id="point_arrive" class="form-control" name="point_arrive" placeholder="Ex: Porto-Novo" required>
            </div>
            <div class="mb-3">
                <label for="dateheure" class="form-label fw-bold">Date et Heure prévues</label>
                <input type="datetime-local" id="dateheure" class="form-control" name="dateheure"  required>
            </div>

            <div class="mb-3">
                <label for="images" class="form-label fw-bold">Image vehicule</label>
                <input type="file" id="images" class="form-control" name="images"  required>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary" name="submit">
                    Ajouter la Course
                </button>
            </div>

            
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>