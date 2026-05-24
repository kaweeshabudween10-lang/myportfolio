<?php
// Central Routing Entry Point
require_once 'controllers/PortfolioController.php';

// Instantiate router traffic handler targeting the controller
$app = new PortfolioController();

// Run application logic loop
$app->index();