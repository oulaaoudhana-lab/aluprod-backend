<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\RawMaterial;
use App\Models\Order;
use App\Models\ProductionTask;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ========== UTILISATEURS ==========
        User::create([
            'name' => 'Ahmed Benali',
            'email' => 'admin@aluprod.dz',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Sara Meziane',
            'email' => 'manager@aluprod.dz',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Karim Oukaci',
            'email' => 'karim@aluprod.dz',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'is_active' => true,
        ]);

        // ========== MATIÈRES PREMIÈRES ==========
        $materials = [
            ['name' => 'Alumine (Al₂O₃)', 'current_stock' => 12400, 'minimum_threshold' => 5000],
            ['name' => 'Cryolite', 'current_stock' => 3200, 'minimum_threshold' => 3500],
            ['name' => 'Anode de carbone', 'current_stock' => 890, 'minimum_threshold' => 1000],
            ['name' => 'Fluorure d\'aluminium', 'current_stock' => 6100, 'minimum_threshold' => 2000],
            ['name' => 'Électrolyte', 'current_stock' => 4500, 'minimum_threshold' => 2000],
        ];

        foreach ($materials as $m) {
            RawMaterial::create($m);
        }

        // ========== COMMANDES ==========
        $orders = [
            [
                'reference' => 'CMD-001',
                'customer_name' => 'Sonatrach',
                'quantity_kg' => 5000,
                'unit_price' => 1200,
                'total_price' => 6000000,
                'status' => 'En cours',
                'delivery_date' => '2024-06-01',
                'user_id' => 1,
            ],
            [
                'reference' => 'CMD-002',
                'customer_name' => 'Cevital',
                'quantity_kg' => 2200,
                'unit_price' => 1250,
                'total_price' => 2750000,
                'status' => 'Livré',
                'delivery_date' => '2024-05-28',
                'user_id' => 1,
            ],
            [
                'reference' => 'CMD-003',
                'customer_name' => 'SNVI',
                'quantity_kg' => 8100,
                'unit_price' => 1180,
                'total_price' => 9558000,
                'status' => 'En attente',
                'delivery_date' => '2024-06-08',
                'user_id' => 2,
            ],
            [
                'reference' => 'CMD-004',
                'customer_name' => 'Lafarge',
                'quantity_kg' => 3400,
                'unit_price' => 1150,
                'total_price' => 3910000,
                'status' => 'Annulé',
                'delivery_date' => '2024-06-02',
                'user_id' => 2,
            ],
            [
                'reference' => 'CMD-005',
                'customer_name' => 'Mobilis',
                'quantity_kg' => 1700,
                'unit_price' => 1300,
                'total_price' => 2210000,
                'status' => 'En cours',
                'delivery_date' => '2024-06-10',
                'user_id' => 3,
            ],
        ];

        foreach ($orders as $o) {
            Order::create($o);
        }

        // ========== TÂCHES DE PRODUCTION ==========
        $tasks = [
            [
                'title' => 'Fusion lot A12',
                'assigned_to' => 3,
                'created_by' => 2,
                'priority' => 'Haute',
                'progress' => 75,
                'status' => 'in_progress',
            ],
            [
                'title' => 'Coulée lingots B5',
                'assigned_to' => 2,
                'created_by' => 1,
                'priority' => 'Normale',
                'progress' => 40,
                'status' => 'in_progress',
            ],
            [
                'title' => 'Contrôle qualité C3',
                'assigned_to' => 3,
                'created_by' => 2,
                'priority' => 'Haute',
                'progress' => 90,
                'status' => 'in_progress',
            ],
            [
                'title' => 'Maintenance four 2',
                'assigned_to' => 3,
                'created_by' => 1,
                'priority' => 'Basse',
                'progress' => 10,
                'status' => 'pending',
            ],
        ];

        foreach ($tasks as $t) {
            ProductionTask::create($t);
        }
    }
}