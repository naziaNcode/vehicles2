<?php
namespace App\Vehicle;

class VehicleManager
{
    private $dataFile = __DIR__ . "/../../data/vehicles.json";
    
    private $redirectUrl = "http://localhost/vehicles/public/";

    // Add Vehicle
    public function addVehicle($data)
    {
        $vehicles = $this->getVehicles();
        $vehicles[] = $data;
        file_put_contents($this->dataFile, json_encode($vehicles, JSON_PRETTY_PRINT));
        header("Location: " . $this->redirectUrl);
        exit;
    }

    // Edit Vehicle
    public function editVehicle($id, $data)
    {
        $vehicles = $this->getVehicles();
        if (isset($vehicles[$id])) {
            $vehicles[$id] = $data;
            file_put_contents($this->dataFile, json_encode($vehicles, JSON_PRETTY_PRINT));
            header("Location: " . $this->redirectUrl);
            exit;
        }
    }

    // Delete Vehicle
    public function deleteVehicle($id)
    {
        $vehicles = $this->getVehicles();
        if (isset($vehicles[$id])) {
            unset($vehicles[$id]);
            $vehicles = array_values($vehicles);
            file_put_contents($this->dataFile, json_encode($vehicles, JSON_PRETTY_PRINT));
            header("Location: " . $this->redirectUrl);
            exit;
        }
    }

    // Get Vehicles
    public function getVehicles(): array
    {
        if (!file_exists($this->dataFile)) {
            return [];
        }
        $json = file_get_contents($this->dataFile);
        return json_decode($json, true) ?? [];
    }
}
