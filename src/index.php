<?php

require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/controllers/FormationController.php";

$controller = new FormationController($pdo);
$action = "show";

if(isset($_GET['action'])) {
    $action = $_GET['action'];
}

if($action === "create") {
    $controller->create($pdo);
}

else if($action === "store") {
    $controller->store($pdo);
}

else {
    $controller->index(); 
}
