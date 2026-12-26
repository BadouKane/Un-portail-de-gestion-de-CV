<?php
session_start();
require '../config/db.php';
require '../models/CV.php';

$cv_id = $_GET['id'] ?? null;
if(!$cv_id){
    header('Location: cv_public.php');
    exit;
}

$cv = CV::getById($cv_id);
if(!$cv){
    header('Location: cv_public.php');
    exit;
}

// Vérifier si le CV est public ou appartient à l'utilisateur
if(!$cv['visible'] && (!isset($_SESSION['user']) || $_SESSION['user']['id'] !== $cv['user_id'])){
    header('Location: cv_public.php');
    exit;
}
 ?>


<nav class="navbar"> 
    <div style="margin-top: 2rem;">
      <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
          <a href="admin/index.php" style="color: #fb923c; font-weight: bold;">Retour à Admin</a>&nbsp; &nbsp; &nbsp; 
      <?php endif; ?>
          <a href="cv_public.php" class="btn-secondary"> Retour aux CV publics</a>
     
    </div>    

    
	<div class=""nav-container>
    
    <div class="nav-container">
        <h2><?= htmlspecialchars($cv['titre']) ?></h2>
        <p style="color: #6b7280; margin-top: 0.5rem;">
            Par <strong><?= htmlspecialchars($cv['prenom'] . ' ' . $cv['nom']) ?></strong>
        </p>
    </div>
    
    <div class="cnav-container">
        <div style="background-color: var(--light); padding: 2rem; border-radius: 8px; margin-bottom: 2rem; line-height: 1.8;">
            <?= nl2br(htmlspecialchars($cv['description'])) ?>
        </div>

        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border); display: flex; gap: 1rem; flex-wrap: wrap; justify-content: space-between; align-items: center;">
            <div style="color: #6b7280; font-size: 0.875rem;">
                <strong>Créé le:</strong> <?= date('d/m/Y H:i', strtotime($cv['date_creation'])) ?><br>
                <strong>Statut:</strong> <?= htmlspecialchars($cv['statut']) ?><br>
                <strong>Visibilité:</strong> <?= $cv['visible'] ? ' Public' : ' Privé' ?>
            </div>
            
            <?php if(isset($_SESSION['user']) && $_SESSION['user']['id'] === $cv['user_id']): ?>
            <div>
                <a href="edit_cv.php?id=<?= $cv['id'] ?>" class="btn-primary">✏️ Éditer</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div style="margin-top: 2rem;">
        <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
            <a href="admin/index.php" style="color: #fb923c; font-weight: bold;">Retour à Admin</a>&nbsp; &nbsp; &nbsp; 
        <?php endif; ?>
            <a href="cv_public.php" class="btn-secondary"> Retour aux CV publics</a>
      
    </div>    
</nav>
<?php include 'includes/footer.php'; ?>