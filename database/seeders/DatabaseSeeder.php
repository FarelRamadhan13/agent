<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\User;
use App\Models\Train;
use App\Models\Nominal;
use App\Models\BusRoute;
use App\Models\Provider;
use App\Models\BusBooking;
use App\Models\PlnNominal;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\BusSchedule;
use App\Models\DataPackage;
use App\Models\Station;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Farel',
            'email' => 'farel@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin'
        ]);

        $users = User::factory(10)->create();
        $buses = Bus::factory(5)->create();
        $busRoutes = BusRoute::factory(10)->create();

        foreach ($buses as $bus) {
            BusSchedule::factory()->create([
                'bus_id' => $bus,
                'route_id' => $busRoutes[rand(0, count($busRoutes) - 1)]
            ]);
        }

        foreach ($users as $user) {
            BusBooking::factory()->create([
                'user_id' => $user,
                'schedule_id' => BusSchedule::inRandomOrder()->take(1)->pluck('id')[0],
            ]);
        }

        //MOBILE CREDIT
        
        $providers = Provider::factory(5)->create();

        foreach($providers as $provider) {
            Nominal::factory(10)->create([
                'provider_id' => $provider->id
            ]);

            DataPackage::factory(10)->create([
                'provider_id' => $provider->id
            ]);
        }

        PlnNominal::factory(10)->create();

        Train::factory(10)->create();
        Station::factory(10)->create();
    }
}
