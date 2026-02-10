<?php
// views/front/event_register.php
?>
<div class="mb-4">
    <h1 class="h3 fw-bold">Inscription à l'événement</h1>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="mb-3">
            <h4 class="h5 mb-1"><?php echo htmlspecialchars($event['titre']); ?></h4>
            <div class="text-muted small"><i class="bi bi-calendar-event"></i> <?php echo htmlspecialchars($event['date_event']); ?></div>
            <div class="text-muted small"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['lieu']); ?></div>
        </div>

        <?php if ($success) : ?>
            <div class="alert alert-success">Votre inscription est bien enregistrée. Merci !</div>
            <a class="btn btn-success btn-fitopia" href="index.php?route=event&id=<?php echo (int) $event['id_event']; ?>">Retour à la fiche</a>
        <?php elseif ($isFull) : ?>
            <div class="alert alert-danger">La capacité de cet événement est atteinte.</div>
            <a class="btn btn-outline-secondary" href="index.php?route=events">Retour aux événements</a>
        <?php else : ?>
            <?php if (!empty($errors)) : ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error) : ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <form method="post" action="index.php?route=register">
                <input type="hidden" name="id_event" value="<?php echo (int) $event['id_event']; ?>">
                <div class="mb-3">
                    <label class="form-label form-required">Nom complet</label>
                    <input type="text" name="nom_participant" class="form-control" placeholder="Votre nom et prénom"
                           value="<?php echo htmlspecialchars($formData['nom_participant']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label form-required">Email</label>
                    <input type="text" name="email_participant" class="form-control" placeholder="exemple@mail.com"
                           value="<?php echo htmlspecialchars($formData['email_participant']); ?>">
                </div>
                <button class="btn btn-success btn-fitopia" type="submit">Confirmer l'inscription</button>
                <a class="btn btn-link" href="index.php?route=event&id=<?php echo (int) $event['id_event']; ?>">Annuler</a>
            </form>
        <?php endif; ?>
    </div>
</div>
