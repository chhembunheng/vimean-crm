<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$controller = new \App\Http\Controllers\DashboardController();
$view = $controller->index();
echo "SUCCESS_VIEW: " . $view->name() . PHP_EOL;
echo "Occupancy Rate: " . $view->getData()['occupancyRate'] . "%" . PHP_EOL;
echo "Total Units: " . $view->getData()['totalRooms'] . PHP_EOL;
echo "Occupied Units: " . $view->getData()['occupiedRooms'] . PHP_EOL;
echo "Monthly Collections: $" . number_format($view->getData()['monthlyRevenue'], 2) . PHP_EOL;
