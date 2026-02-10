<?php
// views/front/event_details.php
?>
<?php if (!$event) : ?>
    <div class="alert alert-warning">Cet événement n'existe pas.</div>
    <a class="btn btn-secondary" href="index.php?route=events">Retour</a>
<?php else : ?>
    <?php if (!empty($success)) : ?>
        <div class="alert alert-success">Inscription confirmée. À très bientôt !</div>
    <?php endif; ?>
    <?php
        $imageName = !empty($event['image_event']) ? $event['image_event'] : 'default-event.jpg';
        $imageSrc = 'images/' . $imageName;
        $isNew = false;
        if (!empty($event['created_at'])) {
            $created = new DateTime($event['created_at']);
            $isNew = $created >= new DateTime('-7 days');
        }
        $price = isset($event['prix_event']) ? (float) $event['prix_event'] : 0.0;
        $priceLabel = $price > 0 ? number_format($price, 2, ',', ' ') . ' €' : 'Gratuit';
    ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-hover shadow-sm">
                <img src="<?php echo htmlspecialchars($imageSrc); ?>" class="img-fluid event-image" alt="<?php echo htmlspecialchars($event['titre']); ?>">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <h1 class="h3 mb-1"><?php echo htmlspecialchars($event['titre']); ?></h1>
                        <div class="d-flex flex-column align-items-end gap-2">
                            <?php if ($event['is_full']) : ?>
                                <span class="badge badge-soft badge-full">Complet</span>
                            <?php elseif ($isNew) : ?>
                                <span class="badge badge-soft badge-new">Nouveau</span>
                            <?php endif; ?>
                            <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($priceLabel); ?></span>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3 mb-3">
                        <span class="icon-pill"><i class="bi bi-calendar-event"></i> <?php echo htmlspecialchars($event['date_event']); ?></span>
                        <span class="icon-pill"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['lieu']); ?></span>
                        <span class="icon-pill"><i class="bi bi-people"></i> <?php echo (int) $event['participants']; ?> participants</span>
                    </div>
                    <p class="event-desc"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Inscription</h5>
                    <?php if ($event['is_full']) : ?>
                        <div class="alert alert-danger mb-0">Cet événement est complet.</div>
                    <?php else : ?>
                        <p class="small text-muted">Réservez votre place en quelques secondes.</p>
                        <a class="btn btn-success btn-fitopia w-100" href="index.php?route=register&id=<?php echo (int) $event['id_event']; ?>">
                            <i class="bi bi-check-circle"></i> S'inscrire
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
