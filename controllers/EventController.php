<?php
// controllers/EventController.php
// Application controller for both front office and back office.

require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Participation.php';

class EventController
{
    private Event $eventModel;
    private Participation $participationModel;

    public function __construct()
    {
        $this->eventModel = new Event();
        $this->participationModel = new Participation();
    }

    private function render(string $view, array $data = [], bool $isAdmin = false): void
    {
        $data['isAdmin'] = $isAdmin;
        extract($data);

        require __DIR__ . '/../views/partials/header.php';
        require __DIR__ . '/../views/' . $view;
        require __DIR__ . '/../views/partials/footer.php';
    }

    private function redirect(string $route, array $params = []): void
    {
        $query = http_build_query(array_merge(['route' => $route], $params));
        header('Location: index.php?' . $query);
        exit;
    }

    private function validateEvent(array $data): array
    {
        $errors = [];

        if (trim($data['titre']) === '') {
            $errors[] = 'Le titre est obligatoire.';
        }

        if (trim($data['description']) === '') {
            $errors[] = 'La description est obligatoire.';
        }

        $date = $data['date_event'] ?? '';
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        if (!$dt || $dt->format('Y-m-d') !== $date) {
            $errors[] = 'La date doit être valide (format YYYY-MM-DD).';
        }

        if (trim($data['lieu']) === '') {
            $errors[] = 'Le lieu est obligatoire.';
        }

        $cap = filter_var($data['capacite'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($cap === false) {
            $errors[] = 'La capacité doit être un nombre entier positif.';
        }

        if (trim($data['type_event']) === '') {
            $errors[] = 'Le type d\'événement est obligatoire.';
        }

        $price = filter_var($data['prix_event'], FILTER_VALIDATE_FLOAT);
        if ($price === false || $price < 0) {
            $errors[] = 'Le prix doit être un nombre positif ou nul.';
        }

        return $errors;
    }

    private function handleImageUpload(?array $file): array
    {
        if (!$file || !isset($file['error'])) {
            return [null, null];
        }

        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Erreur lors de l\'upload de l\'image.'];
        }

        $maxSize = 2 * 1024 * 1024; // 2 MB
        if ($file['size'] > $maxSize) {
            return [null, 'L\'image dépasse la taille maximale autorisée (2 Mo).'];
        }

        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            return [null, 'Le fichier uploadé n\'est pas une image valide.'];
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($ext, $allowed, true)) {
            return [null, 'Format d\'image non autorisé (JPG, PNG, GIF).'];
        }

        $safeName = 'event_' . uniqid('', true) . '.' . $ext;
        $targetDir = __DIR__ . '/../public/images';

        if (!is_dir($targetDir)) {
            if (!mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
                return [null, 'Impossible de créer le dossier des images.'];
            }
        }

        $targetPath = $targetDir . '/' . $safeName;
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return [null, 'Impossible de sauvegarder l\'image sur le serveur.'];
        }

        return [$safeName, null];
    }

    public function listFront(): void
    {
        $search = $_GET['q'] ?? '';
        $sort = $_GET['sort'] ?? 'asc';
        $sort = ($sort === 'desc') ? 'desc' : 'asc';
        $selectedType = $_GET['type'] ?? '';
        $selectedType = trim($selectedType);

        $events = $this->eventModel->all($search, $selectedType !== '' ? $selectedType : null, $sort);

        foreach ($events as &$event) {
            $count = $this->eventModel->countParticipation((int) $event['id_event']);
            $event['participants'] = $count;
            $event['is_full'] = $count >= (int) $event['capacite'];
            $event['places_disponibles'] = max(0, (int) $event['capacite'] - $count);
        }

        $allEvents = $this->eventModel->all('', null, 'asc');
        $types = [];
        foreach ($allEvents as $evt) {
            if (!empty($evt['type_event'])) {
                $types[] = trim($evt['type_event']);
            }
        }
        $types = array_values(array_unique(array_filter($types)));
        sort($types, SORT_NATURAL | SORT_FLAG_CASE);

        $this->render('front/events_list.php', [
            'pageTitle' => 'Événements Fitopia',
            'events' => $events,
            'search' => $search,
            'sort' => $sort,
            'types' => $types,
            'selectedType' => $selectedType,
        ]);
    }

    public function details(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('events');
        }

        $event = $this->eventModel->find($id);
        if (!$event) {
            $this->render('front/event_details.php', [
                'pageTitle' => 'Événement introuvable',
                'event' => null,
            ]);
            return;
        }

        $count = $this->eventModel->countParticipation($id);
        $event['participants'] = $count;
        $event['is_full'] = $count >= (int) $event['capacite'];

        $success = ($_GET['success'] ?? '') === '1';

        $this->render('front/event_details.php', [
            'pageTitle' => $event['titre'],
            'event' => $event,
            'success' => $success,
        ]);
    }

    public function register(): void
    {
        $id = (int) ($_GET['id'] ?? $_POST['id_event'] ?? 0);
        if ($id <= 0) {
            $this->redirect('events');
        }

        $event = $this->eventModel->find($id);
        if (!$event) {
            $this->redirect('events');
        }

        $count = $this->eventModel->countParticipation($id);
        $isFull = $count >= (int) $event['capacite'];

        $errors = [];
        $success = false;
        $formData = [
            'nom_participant' => '',
            'email_participant' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData['nom_participant'] = trim($_POST['nom_participant'] ?? '');
            $formData['email_participant'] = trim($_POST['email_participant'] ?? '');

            if ($formData['nom_participant'] === '') {
                $errors[] = 'Le nom est obligatoire.';
            }

            if ($formData['email_participant'] === '' || !filter_var($formData['email_participant'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Un email valide est obligatoire.';
            }

            if ($isFull) {
                $errors[] = 'La capacité de cet événement est atteinte.';
            }

            if (empty($errors)) {
                $this->participationModel->create([
                    'id_event' => $id,
                    'nom_participant' => $formData['nom_participant'],
                    'email_participant' => $formData['email_participant'],
                ]);
                $success = true;
            }
        }

        $this->render('front/event_register.php', [
            'pageTitle' => 'Inscription',
            'event' => $event,
            'isFull' => $isFull,
            'errors' => $errors,
            'success' => $success,
            'formData' => $formData,
        ]);
    }

    public function dashboard(): void
    {
        $totalEvents = $this->eventModel->countAll();
        $totalParticipants = $this->participationModel->countAll();

        $events = $this->eventModel->all('', null, 'asc');
        $totalFull = 0;
        foreach ($events as $event) {
            $count = $this->eventModel->countParticipation((int) $event['id_event']);
            if ($count >= (int) $event['capacite']) {
                $totalFull++;
            }
        }

        $this->render('back/dashboard.php', [
            'pageTitle' => 'Dashboard',
            'totalEvents' => $totalEvents,
            'totalParticipants' => $totalParticipants,
            'totalFull' => $totalFull,
        ], true);
    }

    public function adminList(): void
    {
        $search = $_GET['q'] ?? '';
        $sort = $_GET['sort'] ?? 'asc';
        $events = $this->eventModel->all($search, null, $sort);

        $this->render('back/events_crud.php', [
            'pageTitle' => 'Gestion des événements',
            'events' => $events,
            'search' => $search,
            'sort' => $sort,
            'message' => $_GET['message'] ?? '',
        ], true);
    }

    public function adminCreate(): void
    {
        $errors = [];
        $formData = [
            'titre' => '',
            'description' => '',
            'date_event' => '',
            'lieu' => '',
            'capacite' => '',
            'type_event' => '',
            'image_event' => '',
            'prix_event' => '0.00',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'titre' => trim($_POST['titre'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'date_event' => trim($_POST['date_event'] ?? ''),
                'lieu' => trim($_POST['lieu'] ?? ''),
                'capacite' => trim($_POST['capacite'] ?? ''),
                'type_event' => trim($_POST['type_event'] ?? ''),
                'image_event' => '',
                'prix_event' => trim($_POST['prix_event'] ?? '0.00'),
            ];

            $errors = $this->validateEvent($formData);

            [$uploadedName, $uploadError] = $this->handleImageUpload($_FILES['image_event'] ?? null);
            if ($uploadError) {
                $errors[] = $uploadError;
            }

            if ($uploadedName) {
                $formData['image_event'] = $uploadedName;
            }

            if (empty($errors)) {
                $this->eventModel->create($formData);
                $this->redirect('admin_events', ['message' => 'Événement ajouté avec succès.']);
            }
        }

        $this->render('back/event_form.php', [
            'pageTitle' => 'Ajouter un événement',
            'formData' => $formData,
            'errors' => $errors,
            'formAction' => 'admin_event_new',
        ], true);
    }

    public function adminEdit(): void
    {
        $id = (int) ($_GET['id'] ?? $_POST['id_event'] ?? 0);
        if ($id <= 0) {
            $this->redirect('admin_events');
        }

        $event = $this->eventModel->find($id);
        if (!$event) {
            $this->redirect('admin_events', ['message' => 'Événement introuvable.']);
        }

        $errors = [];
        $formData = [
            'titre' => $event['titre'],
            'description' => $event['description'],
            'date_event' => $event['date_event'],
            'lieu' => $event['lieu'],
            'capacite' => $event['capacite'],
            'type_event' => $event['type_event'],
            'image_event' => $event['image_event'] ?? '',
            'prix_event' => $event['prix_event'] ?? '0.00',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'titre' => trim($_POST['titre'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'date_event' => trim($_POST['date_event'] ?? ''),
                'lieu' => trim($_POST['lieu'] ?? ''),
                'capacite' => trim($_POST['capacite'] ?? ''),
                'type_event' => trim($_POST['type_event'] ?? ''),
                'image_event' => $event['image_event'] ?? '',
                'prix_event' => trim($_POST['prix_event'] ?? '0.00'),
            ];

            $errors = $this->validateEvent($formData);

            [$uploadedName, $uploadError] = $this->handleImageUpload($_FILES['image_event'] ?? null);
            if ($uploadError) {
                $errors[] = $uploadError;
            }

            if ($uploadedName) {
                $formData['image_event'] = $uploadedName;
            }

            if (empty($errors)) {
                $this->eventModel->update($id, $formData);
                $this->redirect('admin_events', ['message' => 'Événement modifié avec succès.']);
            }
        }

        $this->render('back/event_form.php', [
            'pageTitle' => 'Modifier un événement',
            'formData' => $formData,
            'errors' => $errors,
            'formAction' => 'admin_event_edit',
            'eventId' => $id,
        ], true);
    }

    public function adminDelete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin_events');
        }

        $id = (int) ($_POST['id_event'] ?? 0);
        if ($id > 0) {
            $this->eventModel->delete($id);
        }

        $this->redirect('admin_events', ['message' => 'Événement supprimé.']);
    }
}
