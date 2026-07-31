<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Support\Str;

class MockDataSeeder extends Seeder
{
    public function run(): void
    {
        $organizerUser = User::where('email', 'organizer@srawuna.test')->first();

        // 1. Categories
        $categories = [
            'Musik', 'Workshop', 'Seni & Budaya', 'Konferensi', 'Olahraga'
        ];
        
        $categoryModels = [];
        foreach ($categories as $catName) {
            $categoryModels[$catName] = Category::firstOrCreate([
                'name' => $catName,
                'slug' => Str::slug($catName),
            ], [
                'public_id' => Str::uuid(),
                'is_active' => true,
            ]);
        }

        // 2. Organizations
        $orgNames = [
            'Yayasan Seni Nusantara', 'Solo Tech Community', 'Pemkot Solo - Dinas Kebudayaan', 'Indonesia Tech Association'
        ];
        
        $orgModels = [];
        foreach ($orgNames as $idx => $orgName) {
            $orgModels[$orgName] = Organization::firstOrCreate([
                'name' => $orgName,
            ], [
                'public_id' => Str::uuid(),
                'slug' => Str::slug($orgName),
                'email' => 'contact' . $idx . '@example.com',
                'status' => 'approved',
            ]);
        }

        // 3. Events
        $mockEvents = [
            [
                'title' => 'Lokananta Music Festival 2026',
                'category' => 'Musik',
                'city' => 'Solo',
                'format' => 'Offline',
                'starts_at' => '2026-08-15 16:00:00',
                'ends_at' => '2026-08-15 23:00:00',
                'venue_name' => 'Kompleks Lokananta, Solo',
                'venue_address' => 'Jl. A. Yani No.379 A, Kerten, Kec. Laweyan, Kota Surakarta',
                'organizer' => 'Yayasan Seni Nusantara',
                'banner_path' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=800&h=400&fit=crop&auto=format',
                'description' => 'Festival musik tahunan yang menampilkan musisi-musisi terbaik Indonesia di gedung rekaman bersejarah Lokananta. Nikmati penampilan live dari berbagai genre musik: jazz, folk, indie, dan musik daerah.',
                'terms' => 'Tiket yang sudah dibeli tidak dapat dipindahtangankan. Harap membawa identitas diri saat masuk.',
                'refund_policy' => 'Pengembalian dana penuh tersedia hingga 7 hari sebelum acara. Setelah itu, tiket tidak dapat dikembalikan.',
            ],
            [
                'title' => 'Workshop Creative Coding Solo',
                'category' => 'Workshop',
                'city' => 'Solo',
                'format' => 'Hybrid',
                'starts_at' => '2026-08-22 09:00:00',
                'ends_at' => '2026-08-22 17:00:00',
                'venue_name' => 'Teknopark Solo',
                'venue_address' => 'Jl. Ki Hajar Dewantara No. 19',
                'organizer' => 'Solo Tech Community',
                'banner_path' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=400&fit=crop&auto=format',
                'description' => 'Workshop sehari penuh belajar creative coding menggunakan p5.js dan Three.js. Cocok untuk desainer dan developer yang ingin mengeksplorasi seni generatif.',
                'terms' => 'Peserta wajib membawa laptop dengan spesifikasi minimal RAM 8GB.',
                'refund_policy' => 'Pengembalian dana penuh tersedia hingga 3 hari sebelum acara.',
            ],
            [
                'title' => 'Pasar Seni dan Musik Surakarta',
                'category' => 'Seni & Budaya',
                'city' => 'Solo',
                'format' => 'Offline',
                'starts_at' => '2026-09-05 10:00:00',
                'ends_at' => '2026-09-05 22:00:00',
                'venue_name' => 'Benteng Vastenburg, Solo',
                'venue_address' => 'Kedung Lumbu, Pasar Kliwon, Surakarta',
                'organizer' => 'Pemkot Solo - Dinas Kebudayaan',
                'banner_path' => 'https://images.unsplash.com/photo-1543804417-0d2e5b41d37c?w=800&h=400&fit=crop&auto=format',
                'description' => 'Pasar seni dan musik dua hari yang memadukan penjualan karya seni lokal, pertunjukan musik akustik, dan workshop batik. Diadakan di kawasan Benteng Vastenburg yang ikonik.',
                'terms' => 'Anak-anak di bawah 5 tahun masuk gratis didampingi orang tua.',
                'refund_policy' => 'Tiket tidak dapat dikembalikan setelah pembelian.',
            ],
            [
                'title' => 'Tech Summit Indonesia 2026',
                'category' => 'Konferensi',
                'city' => 'Jakarta',
                'format' => 'Hybrid',
                'starts_at' => '2026-10-10 08:00:00',
                'ends_at' => '2026-10-10 18:00:00',
                'venue_name' => 'Jakarta Convention Center, Jakarta',
                'venue_address' => 'Jl. Jend. Gatot Subroto, Jakarta Pusat',
                'organizer' => 'Indonesia Tech Association',
                'banner_path' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&h=400&fit=crop&auto=format',
                'description' => 'Konferensi teknologi terbesar di Indonesia menghadirkan pembicara dari perusahaan teknologi terkemuka, startup unicorn, dan institusi riset.',
                'terms' => 'Tiket termasuk makan siang dan materi konferensi digital.',
                'refund_policy' => 'Pengembalian dana 80% tersedia hingga 14 hari sebelum acara.',
            ],
        ];

        $eventModels = [];
        foreach ($mockEvents as $mockEvent) {
            $event = Event::firstOrCreate([
                'title' => $mockEvent['title'],
            ], [
                'public_id' => Str::uuid(),
                'slug' => Str::slug($mockEvent['title']),
                'category_id' => $categoryModels[$mockEvent['category']]->id,
                'organization_id' => $orgModels[$mockEvent['organizer']]->id,
                'format' => $mockEvent['format'],
                'starts_at' => $mockEvent['starts_at'],
                'ends_at' => $mockEvent['ends_at'],
                'venue_name' => $mockEvent['venue_name'],
                'venue_address' => $mockEvent['venue_address'],
                'city' => $mockEvent['city'],
                'banner_path' => $mockEvent['banner_path'],
                'description' => $mockEvent['description'],
                'summary' => Str::limit($mockEvent['description'], 150),
                'terms' => $mockEvent['terms'],
                'refund_policy' => $mockEvent['refund_policy'],
                'status' => 'Published',
                'published_at' => now(),
                'created_by' => $organizerUser->id,
            ]);
            
            $eventModels[$event->title] = $event;
        }

        // 4. Ticket Types for Lokananta
        $lokananta = $eventModels['Lokananta Music Festival 2026'];
        
        TicketType::firstOrCreate([
            'event_id' => $lokananta->id,
            'name' => 'Regular',
        ], [
            'public_id' => Str::uuid(),
            'description' => "Akses area umum, Gelang festival, Welcome drink",
            'price' => 150000,
            'capacity' => 800,
            'sales_starts_at' => '2026-07-01 00:00:00',
            'sales_ends_at' => '2026-08-15 16:00:00',
            'max_per_order' => 10,
            'is_active' => true,
            'created_by' => $organizerUser->id,
        ]);

        TicketType::firstOrCreate([
            'event_id' => $lokananta->id,
            'name' => 'VIP',
        ], [
            'public_id' => Str::uuid(),
            'description' => "Akses area VIP, Meet & greet artis, Merchandise eksklusif, Makan malam gala",
            'price' => 300000,
            'capacity' => 200,
            'sales_starts_at' => '2026-07-01 00:00:00',
            'sales_ends_at' => '2026-08-15 16:00:00',
            'max_per_order' => 5,
            'is_active' => true,
            'created_by' => $organizerUser->id,
        ]);
        
        TicketType::firstOrCreate([
            'event_id' => $lokananta->id,
            'name' => 'Komunitas',
        ], [
            'public_id' => Str::uuid(),
            'description' => "Akses area umum, Gratis untuk komunitas terdaftar",
            'price' => 0,
            'capacity' => 200,
            'sales_starts_at' => '2026-07-01 00:00:00',
            'sales_ends_at' => '2026-08-10 23:59:59',
            'max_per_order' => 2,
            'is_active' => true,
            'created_by' => $organizerUser->id,
        ]);
        
        // Workshop Ticket Types
        $workshop = $eventModels['Workshop Creative Coding Solo'];
        TicketType::firstOrCreate([
            'event_id' => $workshop->id,
            'name' => 'Free Entry',
        ], [
            'public_id' => Str::uuid(),
            'description' => "Tiket gratis untuk workshop",
            'price' => 0,
            'capacity' => 60,
            'sales_starts_at' => '2026-07-01 00:00:00',
            'sales_ends_at' => '2026-08-22 09:00:00',
            'max_per_order' => 1,
            'is_active' => true,
            'created_by' => $organizerUser->id,
        ]);

        // Pasar Seni
        $pasar = $eventModels['Pasar Seni dan Musik Surakarta'];
        TicketType::firstOrCreate([
            'event_id' => $pasar->id,
            'name' => 'Tiket Masuk',
        ], [
            'public_id' => Str::uuid(),
            'description' => "Tiket terusan untuk 2 hari",
            'price' => 50000,
            'capacity' => 800,
            'sales_starts_at' => '2026-07-01 00:00:00',
            'sales_ends_at' => '2026-09-05 10:00:00',
            'max_per_order' => 5,
            'is_active' => true,
            'created_by' => $organizerUser->id,
        ]);

        // Tech Summit
        $summit = $eventModels['Tech Summit Indonesia 2026'];
        TicketType::firstOrCreate([
            'event_id' => $summit->id,
            'name' => 'Conference Pass',
        ], [
            'public_id' => Str::uuid(),
            'description' => "Makan siang dan materi",
            'price' => 500000,
            'capacity' => 2000,
            'sales_starts_at' => '2026-07-01 00:00:00',
            'sales_ends_at' => '2026-10-10 08:00:00',
            'max_per_order' => 5,
            'is_active' => true,
            'created_by' => $organizerUser->id,
        ]);
    }
}
