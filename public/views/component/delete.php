<?php
require_once __DIR__ . '/../../../app/Vehicle/autoload.php';
use App\Vehicle\VehicleManager;

$manager = new VehicleManager();

$id = $_GET['id'] ?? null;

if ($id === null) {
    echo "Invalid vehicle ID.";
    exit;
}

$vehicles = $manager->getVehicles();

if (!isset($vehicles[$id])) {
    echo "Vehicle not found.";
    exit;
}

// If confirmed via POST, delete vehicle
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $manager->deleteVehicle($id);
    exit;
}

$vehicle = $vehicles[$id];
?>

<div style="max-width:500px; margin:50px auto; padding:20px; border:1px solid #ddd; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); font-family:Arial,sans-serif;">
    <h2 style="color:#dc3545; text-align:center;">Confirm Delete</h2>
    <p>Are you sure you want to delete the vehicle: <strong><?= htmlspecialchars($vehicle['name']) ?></strong>?</p>
    <form method="post" action="">
        <div style="display:flex; justify-content:space-between; margin-top:20px;">
            <button type="submit" style="padding:10px 20px; background-color:#dc3545; color:white; border:none; border-radius:4px; cursor:pointer;">Delete</button>
            <a href="../../index.php" style="padding:10px 20px; background-color:#6c757d; color:white; text-decoration:none; border-radius:4px;">Cancel</a>
        </div>
    </form>
</div>
