<?php
require_once __DIR__ . '/../app/Vehicle/autoload.php';

use App\Vehicle\VehicleManager;

$manager = new VehicleManager();
$vehicles = $manager->getVehicles();

include './views/include/header.php';
?>

<div style="max-width:1200px; margin:50px auto; font-family:Arial,sans-serif;">
    <h1 style="text-align:center; margin-bottom:40px; color:#333; border-bottom:2px solid #ddd; padding-bottom:15px;">Vehicle Listing</h1>
    <div style="text-align:center; margin-bottom:30px;">
        <a href="./views/component/add.php" style="padding:10px 20px; background-color:#28a745; color:white; text-decoration:none; border-radius:4px;">Add Vehicle</a>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center;">
        <?php if (!empty($vehicles)): ?>
            <?php foreach ($vehicles as $id => $vehicle): ?>
                <div style="width:300px; border:1px solid #ddd; border-radius:8px; overflow:hidden; box-shadow:0 0 10px rgba(0,0,0,0.1);">
                    <img src="<?= $vehicle['image'] ?>" alt="<?= htmlspecialchars($vehicle['name']) ?>" style="width:100%; height:200px; object-fit:cover;">
                    <div style="padding:15px;">
                        <h5 style="margin-bottom:10px; color:#333;"><?= htmlspecialchars($vehicle['name']) ?></h5>
                        <p style="margin:5px 0;">Type: <?= htmlspecialchars($vehicle['type']) ?></p>
                        <p style="margin:5px 0;">Price: $<?= htmlspecialchars($vehicle['price']) ?></p>
                        <div style="display:flex; justify-content:space-between; margin-top:15px;">
                            <a href="./views/component/edit.php?id=<?= $id ?>" style="flex:1; text-align:center; padding:8px; margin-right:5px; background-color:#007bff; color:white; text-decoration:none; border-radius:4px;">Edit</a>
                            <a href="./views/component/delete.php?id=<?= $id ?>" style="flex:1; text-align:center; padding:8px; margin-left:5px; background-color:#dc3545; color:white; text-decoration:none; border-radius:4px;">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; color:#dc3545;">No vehicles added yet.</p>
        <?php endif; ?>
    </div>
</div>
