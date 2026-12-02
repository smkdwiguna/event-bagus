<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EventDummySeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada Admin
        $admin = User::first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Administrator',
                'email' => 'admin@event.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
        }

        // Data Dummy Event
        $events = [
            [
                'title' => 'Jakarta Music Festival 2026',
                'description' => 'Festival musik tahunan terbesar di Jakarta yang menampilkan artis papan atas nasional dan internasional. Nikmati 3 panggung utama dan puluhan tenant kuliner.',
                'location' => 'Gelora Bung Karno, Jakarta',
                'event_date' => now()->addDays(10),
                'quota' => 500,
                'poster' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?q=80&w=1000&auto=format&fit=crop',
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Seminar Nasional Teknologi AI 2026',
                'description' => 'Seminar eksklusif yang membahas masa depan Artificial Intelligence di Indonesia. Menghadirkan pembicara dari perusahaan teknologi ternama.',
                'location' => 'Aula Utama Kampus ITB, Bandung',
                'event_date' => now()->addDays(15),
                'quota' => 200,
                'poster' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1000&auto=format&fit=crop',
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Jogja Kickboxing Championship (Olahraga)',
                'description' => 'Pertandingan kickboxing antar daerah se-Indonesia. Saksikan atlet-atlet terbaik bertarung memperebutkan gelar juara nasional.',
                'location' => 'GOR Among Rogo, Yogyakarta',
                'event_date' => now()->addDays(20),
                'quota' => 300,
                'poster' => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?q=80&w=1000&auto=format&fit=crop',
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Konser Senja Indie: Akustik & Kopi',
                'description' => 'Konser intim dengan nuansa akustik yang santai. Dibawakan oleh musisi indie lokal ternama. Disediakan free flow kopi untuk para penonton.',
                'location' => 'Taman Budaya, Surabaya',
                'event_date' => now()->addDays(5),
                'quota' => 150,
                'poster' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?q=80&w=1000&auto=format&fit=crop',
                'created_by' => $admin->id,
            ],
        ];

        // Simpan ke Database
        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
