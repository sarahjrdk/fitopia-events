<?php
// views/back/events_crud.php
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3">Gestion des événements</h1>
        <p class="text-muted mb-0">Créer, modifier et supprimer des événements.</p>
    </div>
    <a class="btn btn-success btn-fitopia" href="index.php?route=admin_event_new"><i class="bi bi-plus-circle"></i> Ajouter un événement</a>
</div>

<?php if (!empty($message)) : ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form class="row g-2" method="get" action="index.php">
            <input type="hidden" name="route" value="admin_events">
            <div class="col-md-5">
                <input type="text" class="form-control" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Rechercher par titre ou type">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="sort">
                    <option value="asc" <?php echo $sort === 'asc' ? 'selected' : ''; ?>>Date croissante</option>
                    <option value="desc" <?php echo $sort === 'desc' ? 'selected' : ''; ?>>Date décroissante</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary btn-fitopia" type="submit"><i class="bi bi-funnel"></i> Appliquer</button>
                <a class="btn btn-outline-secondary" href="index.php?route=admin_events">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>Titre</th>
                <th>Type</th>
                <th>Date</th>
                <th>Lieu</th>
                <th>Capacité</th>
                <th>Prix</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($events)) : ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Aucun événement trouvé.</td>
                </tr>
            <?php else : ?>
                <?php foreach ($events as $event) : ?>
                    <?php
                        $prix = isset($event['prix_event']) ? (float) $event['prix_event'] : 0.0;
                        $prixLabel = $prix > 0 ? number_format($prix, 2, ',', ' ') . ' €' : 'Gratuit';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($event['titre']); ?></td>
                        <td><?php echo htmlspecialchars($event['type_event']); ?></td>
                        <td><?php echo htmlspecialchars($event['date_event']); ?></td>
                        <td><?php echo htmlspecialchars($event['lieu']); ?></td>
                        <td><?php echo (int) $event['capacite']; ?></td>
                        <td><?php echo htmlspecialchars($prixLabel); ?></td>
                        <td class="text-end table-actions">
                            <a class="btn btn-sm btn-primary btn-fitopia" href="index.php?route=admin_event_edit&id=<?php echo (int) $event['id_event']; ?>">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            <form method="post" action="index.php?route=admin_event_delete" class="d-inline">
                                <input type="hidden" name="id_event" value="<?php echo (int) $event['id_event']; ?>">
                                <button class="btn btn-sm btn-danger" type="submit"><i class="bi bi-trash"></i> Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
