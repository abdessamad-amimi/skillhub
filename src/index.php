<?php
session_start();

require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/controllers/FormationController.php";
require_once __DIR__ . "/controllers/FormateurController.php";
require_once __DIR__ . "/controllers/CategorieController.php";

$formationController = new FormationController($pdo);
$categorieController = new CategorieController($pdo);
$formateurController = new FormateurController($pdo);

$page = $_GET['page'] ?? 'formations';
$action = $_GET['action'] ?? 'index';

function formationRoutes($controller, $action)
{
    $id = (int)($_GET['id'] ?? 0);

    if ($action === "create") {
        $controller->create();
    } else if ($action === "store") {
        $controller->store();
    } else if ($action === "edit" && $id > 0) {
        $controller->edit($id);
    } else if ($action === "update" && $id > 0) {
        $controller->update($id);
    } else if ($action === "delete" && $id > 0) {
        $controller->delete($id);
    } else {
        $controller->index();
    }
}

function categorieRoutes($controller, $action)
{
    $id = (int)($_GET['id'] ?? 0);

    if ($action === "create") {
        $controller->create();
    } else if ($action === "store") {
        $controller->store();
    } else if ($action === "edit" && $id > 0) {
        $controller->edit($id);
    } else if ($action === "update" && $id > 0) {
        $controller->update($id);
    } else if ($action === "delete" && $id > 0) {
        $controller->delete($id);
    } else {
        $controller->index();
    }
}

function formateurRoutes($controller, $action)
{
    $id = (int)($_GET['id'] ?? 0);

    if ($action === "create") {
        $controller->create();
    } else if ($action === "store") {
        $controller->store();
    } else if ($action === "edit" && $id > 0) {
        $controller->edit($id);
    } else if ($action === "update" && $id > 0) {
        $controller->update($id);
    } else if ($action === "delete" && $id > 0) {
        $controller->delete($id);
    } else {
        $controller->index();
    }
}

if ($page === "categories") {
    categorieRoutes($categorieController, $action);
} else if ($page === "formateurs") {
    formateurRoutes($formateurController, $action);
} else {
    formationRoutes($formationController, $action);
}
