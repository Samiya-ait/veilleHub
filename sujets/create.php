<?php
require '../config/database.php';
$formateurs=$pdo->query('SELECT CONCAT(prenom," " ,nom)AS fullName,id FROM formateurs')->fetchAll();
$formateurs_ids=array_column($formateurs,'id');
$titre='';
$category='';
$difficulty='';
$description='';
$formateur_id='';
$errors=[];

$categories=['front','back','bdd','outils','soft_skills'];
$difficulties=[1,2,3];

if($_SERVER['REQUEST_METHOD']==='POST'){
    $titre=trim($_POST['titre']);
    $category=$_POST['category'];
    $difficulty=$_POST['difficulty'];
    $formateur_id=(int)$_POST['formateur_id'];
    $description=$_POST['description'];

    if($titre===''){
        $errors[]='saisez le titre';
    }
    if(!in_array($category,$categories)){
        $errors[]='choisez une catégorie';
    }
    if(!in_array($difficulty,$difficulties)){
        $errors[]='choisez une difficultée';
    }
    if (!in_array($formateur_id,$formateurs_ids)){
        $errors[]='choisez un formateur';
    }
    if(count($errors)===0){
        $pdo->exec("INSERT INTO sujets (titre,category,difficulty,description,formateur_id) 
        VALUES ('$titre','$category','$difficulty','$description','$formateur_id')");
        header('Location: index.php?message=ajout'); 
        exit;
    }
    
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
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
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>


<?php if (count($errors)!==0):?>
<!-- Message d'erreur -->
<div class="alert alert-error">
    <?= ' Merci de corriger les erreurs suivantes :'?>
    <ul>
        <?php foreach($errors as $err): ?>
        <li> <?=  $err ?> </li>
        <?php endforeach ?>
    </ul>
</div>
<?php endif ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($titre) ?>" placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="category">
                    <option value="">— Choisir —</option>
                    <option value="front"
                    <?php
                    if ($category==='front'){
                        echo ('selected');
                    }
                    ?>
                    >Frontend</option>
                    <option value="back"
                    <?php
                    if ($category==='back'){
                        echo ('selected');
                    }
                    ?>
                    >Backend</option>
                    <option value="bdd"
                    <?php
                    if ($category==='bdd'){
                        echo ('selected');
                    }
                    ?>
                    >Base de données</option>
                    <option value="outils"
                    <?php
                    if ($category==='outils'){
                        echo ('selected');
                    }
                    ?>
                    >Outils</option>
                    <option value="soft_skills"
                    <?php
                    if ($category==='soft_skills'){
                        echo ('selected');
                    }
                    ?>
                    >Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulty">
                    <option value="">— Choisir —</option>
                    <option value="1"
                    <?php
                    if ($difficulty==="1"){
                        echo ('selected');
                    }
                    ?>
                    >1 · Facile</option>
                    <option value="2"
                    <?php
                    if ($difficulty==="2"){
                        echo ('selected');
                    }
                    ?>
                    >2 · Moyen</option>
                    <option value="3"
                    <?php
                    if ($difficulty==="3"){
                        echo ('selected');
                    }
                    ?>
                    >3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">— Choisir un formateur —</option>
                <?php foreach($formateurs as $fr) :?>
                <option value="<?= $fr['id']?>"
                <?php
                    if ($formateur_id==$fr['id']){
                        echo ('selected');
                    }
                    ?>
                ><?= htmlspecialchars( $fr['fullName']) ?></option>
                <?php endforeach ?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"><?= htmlspecialchars($description) ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
