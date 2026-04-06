<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Document;
use App\Models\Payment;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Crear usuario administrador ──────────────────────────────
        $admin = User::create([
            'name'       => 'Changarrito Admin',
            'email'      => 'admin@changarrito.com',
            'password'   => Hash::make('Admin1234!'),
            'role'       => 'admin',
            'is_active'  => true,
        ]);

        // ── 2. Crear un cliente de ejemplo ──────────────────────────────
        $clientUser = User::create([
            'name'      => 'Empresa Demo',
            'email'     => 'cliente@demo.com',
            'password'  => Hash::make('Cliente1234!'),
            'role'      => 'client',
            'is_active' => true,
        ]);

        $client = Client::create([
            'user_id'       => $clientUser->id,
            'company_name'  => 'Empresa Demo S.A. de C.V.',
            'rfc'           => 'EDE210101ABC',
            'contact_name'  => 'Juan Pérez',
            'contact_email' => 'cliente@demo.com',
            'contact_phone' => '+52 614 000 0000',
            'address'       => 'Av. Ejemplo 123, Chihuahua, Chih.',
            'internal_notes'=> 'Cliente de prueba creado por el seeder.',
        ]);

        // ── 3. Crear un proyecto de ejemplo ─────────────────────────────
        $project = Project::create([
            'client_id'          => $client->id,
            'name'               => 'Identidad Visual Corporativa',
            'description'        => 'Diseño de logotipo, manual de marca y papelería corporativa.',
            'status'             => 'in_development',
            'start_date'         => now()->subDays(15),
            'estimated_end_date' => now()->addDays(30),
            'total_amount'       => 25000.00,
            'currency'           => 'MXN',
        ]);

        // ── 4. Crear documentos de ejemplo ──────────────────────────────
        Document::create([
            'project_id'  => $project->id,
            'uploaded_by' => $admin->id,
            'name'        => 'Cotización #001 — Identidad Visual',
            'type'        => 'quote',
            'status'      => 'sealed',
            'file_path'   => 'documents/example-quote.pdf',
            'file_name'   => 'cotizacion-001.pdf',
            'file_type'   => 'application/pdf',
            'file_size'   => 102400,
            'sealed_at'   => now()->subDays(14),
            'sealed_ip'   => '127.0.0.1',
            'sealed_by'   => $clientUser->id,
            'version'     => 1,
        ]);

        Document::create([
            'project_id'  => $project->id,
            'uploaded_by' => $admin->id,
            'name'        => 'Avance 1 — Propuestas de logotipo',
            'type'        => 'advance',
            'status'      => 'sent',
            'file_path'   => 'documents/example-advance.jpg',
            'file_name'   => 'avance-logotipo-v1.jpg',
            'file_type'   => 'image/jpeg',
            'file_size'   => 2048000,
            'version'     => 1,
        ]);

        // ── 5. Crear pagos de ejemplo ────────────────────────────────────
        Payment::create([
            'project_id'        => $project->id,
            'concept'           => 'Anticipo 50%',
            'amount'            => 12500.00,
            'currency'          => 'MXN',
            'status'            => 'paid',
            'due_date'          => now()->subDays(10),
            'paid_at'           => now()->subDays(10),
            'payment_reference' => 'REF-001-2024',
        ]);

        Payment::create([
            'project_id' => $project->id,
            'concept'    => 'Liquidación 50%',
            'amount'     => 12500.00,
            'currency'   => 'MXN',
            'status'     => 'pending',
            'due_date'   => now()->addDays(20),
        ]);

        $this->command->info('✅ Seeder ejecutado correctamente.');
        $this->command->info('');
        $this->command->info('Credenciales de acceso:');
        $this->command->info('  Admin  → admin@changarrito.com  / Admin1234!');
        $this->command->info('  Cliente → cliente@demo.com      / Cliente1234!');
    }
}
