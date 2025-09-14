<?php
require_once __DIR__ . '/../../../app/Vehicle/autoload.php';
use App\Vehicle\VehicleManager;

$manager = new VehicleManager();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null; // Cast to integer
$vehicles = $manager->getVehicles();

if ($id === null || !isset($vehicles[$id])) {
    echo "<div style='text-align:center; color:#dc3545; margin-top:50px;'>Vehicle not found.</div>";
    exit;
}

$vehicle = $vehicles[$id];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'  => $_POST['name'],
        'type'  => $_POST['type'],
        'price' => $_POST['price'],
        'image' => $_POST['image']
    ];
    $manager->editVehicle($id, $data);

    // Redirect to index.php after saving
    header("Location: ../../../index.php");
    exit;
}
?>

<div style="max-width:600px; margin:50px auto; padding:30px; border:1px solid #ddd; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); font-family:Arial, sans-serif;">
    <h1 style="text-align:center; margin-bottom:30px; color:#333;">Edit Vehicle</h1>
    <form method="post" action="">
        <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Vehicle Name</label>
            <input type="text" name="name" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;" value="<?= htmlspecialchars($vehicle['name']) ?>" required>
        </div>
        <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Type</label>
            <input type="text" name="type" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;" value="<?= htmlspecialchars($vehicle['type']) ?>" required>
        </div>
        <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Price</label>
            <input type="number" name="price" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;" value="<?= htmlspecialchars($vehicle['price']) ?>" required>
        </div>
        <div style="margin-bottom:20px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Image URL</label>
            <input type="text" name="image" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;" value="<?= htmlspecialchars($vehicle['image']) ?>" required>
        </div>
        <div style="display:flex; justify-content:space-between;">
            <button type="submit" style="padding:10px 20px; background-color:#007bff; color:white; border:none; border-radius:4px; cursor:pointer;">Save Changes</button>
            <a href="../../index.php" style="padding:10px 20px; background-color:#6c757d; color:white; text-decoration:none; border-radius:4px;">Back</a>
        </div>
    </form>
</div>
