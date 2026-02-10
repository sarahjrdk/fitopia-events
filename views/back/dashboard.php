<?php
// views/back/dashboard.php
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Dashboard</h1>
        <p class="text-muted mb-0">Vue d'ensemble de l'activité.</p>
    </div>
    <a class="btn btn-success btn-fitopia" href="index.php?route=admin_events"><i class="bi bi-calendar2-check"></i> Gérer les événements</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card stat-primary shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase mb-1">Total événements</h6>
                        <p class="display-6 mb-0"><?php echo (int) $totalEvents; ?></p>
                    </div>
                    <i class="bi bi-calendar-event display-6"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card stat-danger shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase mb-1">Événements complets</h6>
                        <p class="display-6 mb-0"><?php echo (int) $totalFull; ?></p>
                    </div>
                    <i class="bi bi-exclamation-circle display-6"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card stat-success shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase mb-1">Participants inscrits</h6>
                        <p class="display-6 mb-0"><?php echo (int) $totalParticipants; ?></p>
                    </div>
                    <i class="bi bi-people display-6"></i>
                </div>
            </div>
        </div>
    </div>
</div>
