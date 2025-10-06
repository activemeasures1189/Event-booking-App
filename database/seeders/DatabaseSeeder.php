<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Sample event titles & locations
        $EventTitles = [
            'Music Festival',
            'Tech Conference',
            'Food & Wine Expo',
            'Startup Pitch Night',
            'Book Fair',
            'Charity Gala',
            'Film Premiere',
            'Comedy Show',
            'Art Exhibition',
            'Yoga Workshop',
            'Coding Bootcamp',
            'Dance Performance',
            'Fashion Week',
            'Science Fair',
            'Marathon Run',
        ];

        $EventLocations = [
            'Convention Center',
            'City Hall',
            'Grand Hotel Ballroom',
            'Community Park',
            'Theatre Square',
            'Exhibition Grounds',
            'Downtown Arena',
            'Beachside Pavilion',
            'University Campus',
            'Skyline Rooftop',
        ];

        // 2 organisers
        $organiser1 = User::create([
            'name' => 'Sabby Organiser',
            'email' => 'sabby@griffithevents.com',
            'password' => Hash::make('password123'),
            'type' => 'organiser',
        ]);

        $organiser2 = User::create([
            'name' => 'Megan Organiser',
            'email' => 'megan@griffithevents.com',
            'password' => Hash::make('password123'),
            'type' => 'organiser',
        ]);

        // 10 attendees
        User::create([
            'name' => 'Josh Attendee',
            'email' => 'josh@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);

        User::create([
            'name' => 'Martin Attendee',
            'email' => 'martin@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);
        User::create([
            'name' => 'Sam Attendee',
            'email' => 'sam@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);
        
        User::create([
            'name' => 'Lucas Attendee',
            'email' => 'lucas@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);
        
        User::create([
            'name' => 'Simon Attendee',
            'email' => 'simon@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);
        
        User::create([
            'name' => 'Sabby Attendee',
            'email' => 'sabby@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);
        
        User::create([
            'name' => 'Anna Attendee',
            'email' => 'anna@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);
        
        User::create([
            'name' => 'Klyde Attendee',
            'email' => 'klyde@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);
        
        User::create([
            'name' => 'Kristy Attendee',
            'email' => 'kristy@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);
        
        User::create([
            'name' => 'Rod Attendee',
            'email' => 'rod@email.com',
            'password' => Hash::make('password123'),
            'type' => 'attendee',
        ]);

        // Create 15 events
        for ($i = 0; $i < 15; $i++) {
            Event::create([
                'title' => $EventTitles[$i],
                'description' => "Details about " . $EventTitles[$i],
                'starts_at' => now()->addDays(rand(1,60))->setTime(rand(9,20),0),
                'location' => Arr::random($EventLocations),
                'capacity' => rand(10,100),
                'organiser_id' => Arr::random([$organiser1->id, $organiser2->id]),
            ]);
        }
    }
}
