<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        // Already data thakle abar insert hobe na
        if (DB::table('contacts')->count() > 0) {
            return;
        }

        DB::table('contacts')->insert([
            'office_title_bn'       => 'কেন্দ্রীয় কার্যালয়',
            'office_title_en'       => 'Head Office',
            'address_bn'            => "বাড়ি #১২, রোড #৫\nধানমন্ডি, ঢাকা-১২০৫",
            'address_en'            => "House #12, Road #5\nDhanmondi, Dhaka-1205",
            'contact_number'        => '+8801700000000',
            'member_support_number' => '+8801800000000',
            'email'                 => 'info@example.com',
            'support_email'         => 'support@example.com',
            'office_hours_bn'       => "শনিবার - বৃহস্পতিবার: সকাল ৯টা - বিকাল ৫টা\nশুক্রবার: বন্ধ",
            'office_hours_en'       => "Saturday - Thursday: 9:00 AM - 5:00 PM\nFriday: Closed",
            'location_title_bn'     => 'আমাদের অবস্থান',
            'location_title_en'     => 'Our Location',
            'map_embed_url'         => 'https://www.google.com/maps/embed?pb=YOUR_EMBED_CODE',
            'map_redirect_url'      => 'https://maps.google.com/?q=Dhanmondi,Dhaka',
            'is_active'             => 1,
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);
    }
}
