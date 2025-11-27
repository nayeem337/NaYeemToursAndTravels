<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


use App\Models\CompanySetting;



class CompanySettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        CompanySetting::create([
            
            'phone_number'     => ' 01572109979',
            'email'            => 'jannatulnayeem333@gmail.com',
            // Assume a default logo path; upload manually if needed
            'logo'             => 'logos/NaYeemToursAndTravels_logo_2.png',
            
            'address'          => 'Flat 4D, House 562, Kakoli Apartment, Moddho
                                   Monipur, Dhaka 1216',

            'website_link'     => 'https://github.com/nayeem337',
            'facebook_link'    => 'https://www.facebook.com/limonalahasan/',
            'twitter_link'     => 'https://x.com/jannatu71941782',
            'instagram_link'   => 'https://www.instagram.com/lmn_deadlynoise/',
            'linkedin_link'    => 'https://www.linkedin.com/in/jannatul-nayeem-8825b9168/',
            
        ]);
    }


    
}