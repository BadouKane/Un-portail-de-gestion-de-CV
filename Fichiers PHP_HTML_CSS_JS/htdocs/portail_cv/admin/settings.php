<?php
require_once __DIR__.'/includes/header.php';
require '../../config/db.php';

$db = DB::connect();
$error = '';
$success = '';

// Récupérer ou créer les paramètres
$settings_result = $db->query("SELECT * FROM settings LIMIT 1")->fetch();

if($_POST){
    try {
        $site_name = $_POST['site_name'] ?? 'Portail CV';
        $site_description = $_POST['site_description'] ?? '';
        $items_per_page = (int)($_POST['items_per_page'] ?? 10);

        if($settings_result){
            $stmt = $db->prepare("UPDATE settings SET site_name=?, site_description=?, items_per_page=? WHERE id=1");
        } else {
            $stmt = $db->prepare("INSERT INTO settings (site_name, site_description, items_per_page) VALUES (?, ?, ?)");
        }
        
        $stmt->execute([$site_name, $site_description, $items_per_page]);
        $success = 'Paramètres enregistrés!';
        
        // Recharger
        $settings_result = $db->query("SELECT * FROM settings LIMIT 1")->fetch();
    } catch(Exception $e){
        $error = 'Erreur: ' . htmlspecialchars($e->getMessage());
    }
}

$page_title = "Paramètres - Administration";
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h2> Paramètres du site</h2>
    </div>
    
    <div class="card-body">
        <?php if($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post">

            <div class="form-group">
                <label for="items_per_page">Éléments par page</label>
                <input type="number" id="items_per_page" name="items_per_page" 
                       value="<?= htmlspecialchars($settings_result['items_per_page'] ?? 10) ?>" min="5" max="100">
            </div>

            <div class="card-footer">
                <button type="submit" class="btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>