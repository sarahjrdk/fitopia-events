<?php
// views/back/event_form.php
$imagePreview = !empty($formData['image_event']) ? 'images/' . $formData['image_event'] : '';
$prixValue = isset($formData['prix_event']) ? (string) $formData['prix_event'] : '0.00';
?>
<h1 class="h3 mb-3"><?php echo htmlspecialchars($pageTitle); ?></h1>

<?php if (!empty($errors)) : ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i>
        <?php foreach ($errors as $error) : ?>
            <div><?php echo htmlspecialchars($error); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-card">
    <form method="post" action="index.php?route=<?php echo htmlspecialchars($formAction); ?>" enctype="multipart/form-data">
        <?php if (!empty($eventId)) : ?>
            <input type="hidden" name="id_event" value="<?php echo (int) $eventId; ?>">
        <?php endif; ?>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label form-required">Titre</label>
                <input type="text" name="titre" class="form-control" placeholder="Ex: Yoga Sunrise"
                       value="<?php echo htmlspecialchars($formData['titre']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label form-required">Type d'événement</label>
                <input type="text" name="type_event" class="form-control" placeholder="Yoga, Nutrition, Cardio..."
                       value="<?php echo htmlspecialchars($formData['type_event']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label form-required">Date (YYYY-MM-DD)</label>
                <input type="text" name="date_event" class="form-control" placeholder="2026-03-10"
                       value="<?php echo htmlspecialchars($formData['date_event']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label form-required">Lieu</label>
                <input type="text" name="lieu" class="form-control" placeholder="Parc Central"
                       value="<?php echo htmlspecialchars($formData['lieu']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label form-required">Capacité</label>
                <input type="text" name="capacite" class="form-control" placeholder="20"
                       value="<?php echo htmlspecialchars($formData['capacite']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label for="prix_event" class="form-label form-required">Prix de l'événement (€)</label>
                <input type="number" step="0.01" min="0" class="form-control" name="prix_event" id="prix_event"
                       placeholder="Ex : 20.00" value="<?php echo htmlspecialchars($prixValue); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Image de l'événement</label>
                <input type="file" name="image_event" class="form-control" accept="image/*" id="imageInput">
                <div class="form-text">Formats autorisés : JPG, PNG, GIF (max 2 Mo).</div>
                <?php if (!empty($formData['image_event'])) : ?>
                    <div class="form-text">Image actuelle : <?php echo htmlspecialchars($formData['image_event']); ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label form-required">Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Décrivez l'événement..."><?php echo htmlspecialchars($formData['description']); ?></textarea>
            </div>
            <div class="col-12">
                <div class="border rounded p-3 bg-light">
                    <div class="mb-2 text-muted">Aperçu image</div>
                    <img id="imagePreview" src="<?php echo htmlspecialchars($imagePreview); ?>" alt="Aperçu"
                         class="img-fluid <?php echo $imagePreview ? '' : 'd-none'; ?>">
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary btn-fitopia" type="submit"><i class="bi bi-save"></i> Enregistrer</button>
            <a class="btn btn-outline-secondary" href="index.php?route=admin_events">Annuler</a>
        </div>
    </form>
</div>

<script>
    (function () {
        var input = document.getElementById('imageInput');
        var preview = document.getElementById('imagePreview');
        if (!input || !preview) {
            return;
        }
        input.addEventListener('change', function () {
            if (!input.files || !input.files[0]) {
                return;
            }
            var file = input.files[0];
            var reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
