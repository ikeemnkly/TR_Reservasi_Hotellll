<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\PetCategory;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo
        User::create(['name' => 'Admin PetCare', 'email' => 'admin@gmail.com', 'phone' => '081234567890', 'role' => 'admin', 'password' => 'password']);
        $budi = User::create(['name' => 'Anak Baik', 'email' => 'baik@gmail.com', 'phone' => '089876543210', 'role' => 'user', 'password' => 'password']);
        $siti = User::create(['name' => 'Jenifer fer', 'email' => 'jeni@gmail.com', 'phone' => '083452348976', 'role' => 'user', 'password' => 'password']);

        // Kategori hewan
        $cat = collect(['Kucing', 'Anjing', 'Kelinci', 'Hamster'])
            ->mapWithKeys(fn ($n) => [$n => PetCategory::create(['name' => $n])]);

        // Layanan
        $s = [];
        $s['hk'] = Service::create(['pet_category_id' => $cat['Kucing']->id, 'name' => 'Hotel Kucing Reguler', 'type' => 'hotel', 'price' => 50000, 'daily_capacity' => 5, 'description' => 'Kandang bersih ber-AC, makan 2x sehari.']);
        $s['ha'] = Service::create(['pet_category_id' => $cat['Anjing']->id, 'name' => 'Hotel Anjing Premium', 'type' => 'hotel', 'price' => 100000, 'daily_capacity' => 3, 'description' => 'Kandang luas, jalan-jalan pagi dan sore.']);
        $s['hr'] = Service::create(['pet_category_id' => $cat['Kelinci']->id, 'name' => 'Hotel Kelinci', 'type' => 'hotel', 'price' => 30000, 'daily_capacity' => 4, 'description' => 'Kandang khusus kelinci dengan pakan sayur segar.']);
        $s['gk'] = Service::create(['pet_category_id' => $cat['Kucing']->id, 'name' => 'Grooming Kucing Lengkap', 'type' => 'grooming', 'price' => 85000, 'daily_capacity' => 6, 'description' => 'Mandi, sisir, potong kuku, bersih telinga.']);
        $s['ga'] = Service::create(['pet_category_id' => $cat['Anjing']->id, 'name' => 'Grooming Anjing Lengkap', 'type' => 'grooming', 'price' => 150000, 'daily_capacity' => 4, 'description' => 'Mandi anti kutu, blow dry, potong kuku.']);
        $s['gb'] = Service::create(['pet_category_id' => $cat['Hamster']->id, 'name' => 'Grooming Hamster', 'type' => 'grooming', 'price' => 40000, 'daily_capacity' => 3, 'description' => 'Perawatan bulu dan pemotongan kuku.']);

        // Contoh booking
        $this->makeBooking($budi, $s['hk'], 'Mimi', now()->addDays(3), now()->addDays(6), 'pending');
        $this->makeBooking($budi, $s['gk'], 'Mimi', now()->addDays(2), null, 'approved');
        $this->makeBooking($siti, $s['ha'], 'Rex', now()->addDays(1), now()->addDays(4), 'approved');
        $this->makeBooking($siti, $s['ga'], 'Rex', now()->subDays(10), null, 'completed');
    }

    private function makeBooking(User $user, Service $service, string $pet, $start, $end, string $status): void
    {
        $q = $service->quote($start->toDateString(), $end?->toDateString());

        $booking = Booking::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'pet_name' => $pet,
            'start_date' => $q['start'],
            'end_date' => $q['end'],
            'days' => $q['days'],
            'total_price' => $q['total'],
            'status' => $status,
        ]);

        $booking->logs()->create(['changed_by' => $user->id, 'status' => 'pending', 'note' => 'Booking dibuat (data awal seeder)']);
    }
}
