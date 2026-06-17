<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctorUser = User::create([
            'name'=>'Dr. Budi',
            'email'=>'doctor1@vitaguard.com',
            'password'=>Hash::make('doctor123'),
            'role'=>'doctor'
        ]);

        Doctor::create([
            'user_id'=>$doctorUser->id,
            'specialization'=>'Dokter Umum',
            'phone'=>'08123456789',
            'address'=>'Surabaya',
            'schedule'=>'Monday,Tuesday,Wednesday,Thursday,Friday|08:00-16:00'
        ]);
    }
}
