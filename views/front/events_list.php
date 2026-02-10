<?php
// views/front/events_list.php
$types = $types ?? [];
$selectedType = $selectedType ?? '';
?>
<div class="mb-4">
    <h1 class="h2 fw-bold">Événements Fitopia</h1>
    <p class="text-muted">Bougez, respirez, progressez : choisissez l'événement qui vous ressemble.</p>
</div>

<div class="filter-panel mb-4">
    <form class="row g-2 align-items-center" method="get" action="index.php">
        <input type="hidden" name="route" value="events">
        <div class="col-md-5">
            <input class="form-control" type="text" name="q"
                   value="<?php echo htmlspecialchars($search); ?>"
                   placeholder="Rechercher par titre">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="type">
                <option value="">Tous les types</option>
                <?php foreach ($types as $type) : ?>
                    <option value="<?php echo htmlspecialchars($type); ?>" <?php echo $selectedType === $type ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($type); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="sort">
                <option value="asc" <?php echo $sort === 'asc' ? 'selected' : ''; ?>>Date croissante</option>
                <option value="desc" <?php echo $sort === 'desc' ? 'selected' : ''; ?>>Date décroissante</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary btn-fitopia" type="submit"><i class="bi bi-funnel"></i> Filtrer</button>
        </div>
    </form>
</div>

<div class="row g-4">
    <?php if (empty($events)) : ?>
        <div class="col-12">
            <div class="alert alert-info">Aucun événement disponible pour le moment.</div>
        </div>
    <?php else : ?>
        <?php foreach ($events as $event) : ?>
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
            <div class="col-12 mb-4">
                <div class="card card-hover shadow-sm">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-md-4">
                            <img src="<?php echo htmlspecialchars($imageSrc); ?>" class="img-fluid h-100 w-100 event-image"
                                 alt="<?php echo htmlspecialchars($event['titre']); ?>">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body h-100 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="event-title mb-1"><?php echo htmlspecialchars($event['titre']); ?></h5>
                                    <div class="d-flex flex-column align-items-end gap-2">
                                        <?php if ($event['places_disponibles'] == 0) : ?>
                                            <span class="badge badge-soft badge-full">Complet</span>
                                        <?php elseif ($isNew) : ?>
                                            <span class="badge badge-soft badge-new">Nouveau</span>
                                        <?php endif; ?>
                                        <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($priceLabel); ?></span>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap gap-3 mb-2">
                                    <span class="icon-pill"><i class="bi bi-calendar-event"></i> <?php echo htmlspecialchars($event['date_event']); ?></span>
                                    <span class="icon-pill"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['lieu']); ?></span>
                                    <span class="icon-pill"><i class="bi bi-people"></i> <?php echo (int) $event['participants']; ?> participants</span>
                                </div>
                                <p class="event-desc mb-3"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                                <div class="mt-auto d-flex flex-wrap gap-2 align-items-center justify-content-between">
                                    <?php if ($event['places_disponibles'] > 0) : ?>
                                        <span class="text-success fw-semibold">Places disponibles : <?php echo (int) $event['places_disponibles']; ?></span>
                                    <?php else : ?>
                                        <span class="text-danger fw-semibold">Places indisponibles</span>
                                    <?php endif; ?>
                                    <div class="d-flex gap-2">
                                        <a class="btn btn-primary btn-fitopia" href="index.php?route=event&id=<?php echo (int) $event['id_event']; ?>">
                                            Voir détails
                                        </a>
                                        <?php if ($event['places_disponibles'] > 0) : ?>
                                            <a class="btn btn-success btn-fitopia" href="index.php?route=register&id=<?php echo (int) $event['id_event']; ?>">
                                                S'inscrire
                                            </a>
                                        <?php else : ?>
                                            <button class="btn btn-danger" disabled>Complet</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
