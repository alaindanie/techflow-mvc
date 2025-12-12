<?php
$title = "Signaler un problème";
ob_start();
?>

<section class="section report">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Signaler un problème</h2>
            <p class="section-subtitle">
                Aidez-nous à améliorer votre quartier en signalant les problèmes que vous rencontrez
            </p>
        </div>

        <div class="report-form">
            <form method="POST">
                <div class="form-group">
                    <label for="title">Titre du problème</label>
                    <input type="text" id="title" name="title" placeholder="Ex: Poubelles débordantes" required>
                </div>

                <div class="form-group">
                    <label for="category_id">Catégorie</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Choisissez une catégorie</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>">
                                <?php echo $category['icon'] . ' ' . $category['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="location">Localisation exacte</label>
                    <input type="text" id="location" name="location" placeholder="Ex: Rue de la Paix, devant le numéro 15" required>
                </div>

                <div class="form-group">
                    <label for="description">Description détaillée</label>
                    <textarea id="description" name="description" placeholder="Décrivez le problème en détail..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="urgency">Niveau d'urgence</label>
                    <select id="urgency" name="urgency" required>
                        <option value="faible">Faible (gêne mineure)</option>
                        <option value="moyen" selected>Moyen (gêne importante)</option>
                        <option value="élevé">Élevé (danger immédiat)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="image_url">Image (URL optionnelle)</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://...">
                </div>

                <button type="submit" class="btn btn-green" style="width: 100%;">
                    Signaler le problème
                </button>
            </form>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include '../views/layout.php';
?>