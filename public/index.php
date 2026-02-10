<?php
// public/index.php
// Front controller and router for the Fitopia events module.

require_once __DIR__ . '/../controllers/EventController.php';

$controller = new EventController();
$route = $_GET['route'] ?? 'events';

switch ($route) {
    case 'events':
        $controller->listFront();
        break;
    case 'event':
        $controller->details();
        break;
    case 'register':
        $controller->register();
        break;
    case 'admin':
        $controller->dashboard();
        break;
    case 'admin_events':
        $controller->adminList();
        break;
    case 'admin_event_new':
        $controller->adminCreate();
        break;
    case 'admin_event_edit':
        $controller->adminEdit();
        break;
    case 'admin_event_delete':
        $controller->adminDelete();
        break;
    default:
        $controller->listFront();
        break;
}
