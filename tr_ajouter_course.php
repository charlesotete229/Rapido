<?php
include 'connexion.php';

  


if (isset($_POST['submit'])) {

    // Récupération et sécurisation des données du formulaire
    $point_depart = mysqli_real_escape_string($connexion, trim($_POST['point_depart']));
    $point_arrive = mysqli_real_escape_string($connexion, trim($_POST['point_arrive']));
    $dateheure = mysqli_real_escape_string($connexion, $_POST['dateheure']);
    $images = $_FILES['images']['name'];
    $extention = explode(".", $images);
    $vraiExtension = strtolower(end($extention));
    $tablrExt = ['jpg','jpeg','png','gif'];

    $chemin = ""; // initialisation

    if(in_array($vraiExtension,$tablrExt)) {
        $nomFichier = date("Y-m-d")."_".date("H-i-s");
        $vraiNomFichier = $nomFichier.".".$vraiExtension;
        $chemin = "image/".$vraiNomFichier;
        $fichierTemp = $_FILES['images']['tmp_name'];
        move_uploaded_file($fichierTemp,$chemin);
    } else {
        header("location: ajouter_course.php?error=1");
        exit;
    }

    // Vérification que les champs ne sont pas vides
    if (!empty($point_depart) && !empty($point_arrive) && !empty($dateheure)) {

        // Insertion avec statut "en_attente" par défaut
        $requete = "INSERT INTO courses (point_depart, point_arrive, date_heure, statut, `image_véhicule`, chauffeur_id)
                    VALUES ('$point_depart', '$point_arrive', '$dateheure', 'en_attente', '$chemin', NULL)";
        $execution = mysqli_query($connexion, $requete);

        if (!$execution) {
          die(mysqli_error($connexion));
        }

        if ($execution) {
            // Redirection avec message de succes
            header("location: ajouter_course.php?success=1");
        } else {
            header("location: ajouter_course.php?error=1");
        }

    } else {
        header("location: ajouter_course.php?error=1");
    }

} else {
    header("location: ajouter_course.php");
}
?>