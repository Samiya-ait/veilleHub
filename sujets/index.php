<?php
require '../config/database.php';
$sujets=$pdo->query('SELECT  s.id,s.titre,s.category,s.difficulty,CONCAT(f.nom," ",f.prenom) AS fullName 
FROM sujets s JOIN  formateurs f 
ON f.id=s.formateur_id ORDER BY s.created_at ')->fetchAll();
$category=['back' => 'back-end','front'=>'front-end','bdd'=>'base de données','outils'=>'Outils','soft_skills'=>'Soft Skills'];

$difficulty=[1=>'facile',2=>'moyenne',3=>'difficile'];
$difficultyColor = [
    1 => 'badge-green',
    2 => 'badge-orange',
    3 => 'badge-red'
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
<?php if (isset($_GET['message']) && $_GET['message'] === 'ajout'): ?>
<div class="alert alert-success"><?= 'Le sujet a bien été enregistré.' ?></div>
<?php endif ?>
<!-- Message d'erreur -->
<?php if (isset($_GET['error']) && $_GET['error'] === 'suppression'): ?>
<div class="alert alert-error"><?='Ce sujet a déjà été présenté : il ne peut pas être supprimé.'?></div>
<?php endif ?>
<!-- Message de suppression -->
<?php if (isset($_GET['message']) && $_GET['message'] === 'suppression'): ?>
<div class="alert alert-success"><?= 'Le sujet est supprimé.' ?></div>
<?php endif ?>
<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sujets as $suj):?>
            <tr>
                <td><?=htmlspecialchars( $suj['titre']) ?></td>
                <td><span class="badge"><?= $category[$suj['category'] ]?></span></td>
                <td><span class="badge <?= $difficultyColor[$suj['difficulty']] ?>"><?=htmlspecialchars($difficulty[ $suj['difficulty']])?></span></td>
                <td><?= htmlspecialchars($suj['fullName']) ?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?= $suj['id'] ?>">Modifier</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?= $suj['id'] ?>">
                        <button class="btn btn-danger btn-sm" type="submit" >Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
