<?php

namespace Database\Seeders;

use App\Models\PetProfile;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;

class UsersWithPetsSeeder extends Seeder
{
    /**
     * Seed 5 users, each with a user profile and 5 pet profiles.
     */
    public function run(): void
    {
        $users = [
            [
                'first_name' => 'Alex',
                'last_name' => 'Rivera',
                'email' => 'alex@pawpilot.test',
                'phone_number' => '09171234501',
                'address' => '12 Maple St, Makati',
                'pets' => [
                    ['name' => 'Buddy', 'species' => 'Dog', 'breed' => 'Golden Retriever', 'gender' => 'Male', 'date_of_birth' => '2022-04-12'],
                    ['name' => 'Mochi', 'species' => 'Cat', 'breed' => 'Scottish Fold', 'gender' => 'Female', 'date_of_birth' => '2023-01-19'],
                    ['name' => 'Kiwi', 'species' => 'Bird', 'breed' => 'Cockatiel', 'gender' => 'Male', 'date_of_birth' => '2023-08-05'],
                    ['name' => 'Coco', 'species' => 'Dog', 'breed' => 'Toy Poodle', 'gender' => 'Female', 'date_of_birth' => '2021-11-30'],
                    ['name' => 'Biscuit', 'species' => 'Rabbit', 'breed' => 'Holland Lop', 'gender' => 'Male', 'date_of_birth' => '2024-02-14'],
                ],
            ],
            [
                'first_name' => 'Maya',
                'last_name' => 'Santos',
                'email' => 'maya@pawpilot.test',
                'phone_number' => '09171234502',
                'address' => '45 Narra Ave, Quezon City',
                'pets' => [
                    ['name' => 'Luna', 'species' => 'Dog', 'breed' => 'Siberian Husky', 'gender' => 'Female', 'date_of_birth' => '2021-06-22'],
                    ['name' => 'Oliver', 'species' => 'Cat', 'breed' => 'British Shorthair', 'gender' => 'Male', 'date_of_birth' => '2022-09-10'],
                    ['name' => 'Peanut', 'species' => 'Hamster', 'breed' => 'Syrian', 'gender' => 'Male', 'date_of_birth' => '2024-05-01'],
                    ['name' => 'Daisy', 'species' => 'Dog', 'breed' => 'Beagle', 'gender' => 'Female', 'date_of_birth' => '2020-12-03'],
                    ['name' => 'Neko', 'species' => 'Cat', 'breed' => 'Siamese', 'gender' => 'Female', 'date_of_birth' => '2023-03-17'],
                ],
            ],
            [
                'first_name' => 'Liam',
                'last_name' => 'Cruz',
                'email' => 'liam@pawpilot.test',
                'phone_number' => '09171234503',
                'address' => '88 Acacia Rd, Taguig',
                'pets' => [
                    ['name' => 'Max', 'species' => 'Dog', 'breed' => 'Pembroke Welsh Corgi', 'gender' => 'Male', 'date_of_birth' => '2022-02-08'],
                    ['name' => 'Shadow', 'species' => 'Cat', 'breed' => 'Maine Coon', 'gender' => 'Male', 'date_of_birth' => '2021-07-14'],
                    ['name' => 'Sunny', 'species' => 'Bird', 'breed' => 'Lovebird', 'gender' => 'Female', 'date_of_birth' => '2023-10-25'],
                    ['name' => 'Rocky', 'species' => 'Dog', 'breed' => 'French Bulldog', 'gender' => 'Male', 'date_of_birth' => '2023-04-09'],
                    ['name' => 'Bella', 'species' => 'Cat', 'breed' => 'Ragdoll', 'gender' => 'Female', 'date_of_birth' => '2022-11-11'],
                ],
            ],
            [
                'first_name' => 'Chloe',
                'last_name' => 'Mendoza',
                'email' => 'chloe@pawpilot.test',
                'phone_number' => '09171234504',
                'address' => '21 Pine St, Pasig',
                'pets' => [
                    ['name' => 'Milo', 'species' => 'Cat', 'breed' => 'Persian', 'gender' => 'Male', 'date_of_birth' => '2021-03-29'],
                    ['name' => 'Charlie', 'species' => 'Dog', 'breed' => 'Shih Tzu', 'gender' => 'Male', 'date_of_birth' => '2020-08-18'],
                    ['name' => 'Clover', 'species' => 'Rabbit', 'breed' => 'Netherland Dwarf', 'gender' => 'Female', 'date_of_birth' => '2023-06-07'],
                    ['name' => 'Zoe', 'species' => 'Dog', 'breed' => 'Pomeranian', 'gender' => 'Female', 'date_of_birth' => '2022-12-20'],
                    ['name' => 'Ginger', 'species' => 'Cat', 'breed' => 'Bengal', 'gender' => 'Female', 'date_of_birth' => '2023-09-02'],
                ],
            ],
            [
                'first_name' => 'Noah',
                'last_name' => 'Reyes',
                'email' => 'noah@pawpilot.test',
                'phone_number' => '09171234505',
                'address' => '7 Cedar Blvd, Cebu City',
                'pets' => [
                    ['name' => 'Cooper', 'species' => 'Dog', 'breed' => 'Labrador Retriever', 'gender' => 'Male', 'date_of_birth' => '2021-05-15'],
                    ['name' => 'Cleo', 'species' => 'Cat', 'breed' => 'Sphynx', 'gender' => 'Female', 'date_of_birth' => '2022-07-23'],
                    ['name' => 'Pepper', 'species' => 'Dog', 'breed' => 'Dachshund', 'gender' => 'Male', 'date_of_birth' => '2023-01-31'],
                    ['name' => 'Bubbles', 'species' => 'Fish', 'breed' => 'Betta', 'gender' => 'Male', 'date_of_birth' => '2024-03-10'],
                    ['name' => 'Willow', 'species' => 'Dog', 'breed' => 'Border Collie', 'gender' => 'Female', 'date_of_birth' => '2022-04-28'],
                ],
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['first_name'].' '.$userData['last_name'],
                    'password' => 'password',
                ],
            );

            UserProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'first_name' => $userData['first_name'],
                    'last_name' => $userData['last_name'],
                    'phone_number' => $userData['phone_number'],
                    'address' => $userData['address'],
                ],
            );

            foreach ($userData['pets'] as $index => $petData) {
                PetProfile::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'name' => $petData['name'],
                    ],
                    [
                        ...$petData,
                        'is_selected' => $index === 0,
                    ],
                );
            }
        }
    }
}

