<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class ContactPageSeeder extends Seeder
{
    public function run(): void
    {
        if (WebsiteItem::where('type', 'contact')->exists()) {
            return;
        }
        $items = [
            ['title_bn' => 'যোগাযোগ', 'title_en' => 'Contact us', 'subtitle_bn' => 'আপনার মতামত, পরামর্শ বা যেকোনো জিজ্ঞাসার জন্য আমাদের সাথে যোগাযোগ করুন', 'subtitle_en' => 'Contact us with your feedback, suggestions or questions.', 'image_path' => 'assets/frontend/sko/assets/images/hero-banner.jpg', 'settings' => ['group' => 'hero']],
            ['title_bn' => 'প্রধান কার্যালয়', 'title_en' => 'Head office', 'settings' => ['group' => 'address', 'body_bn' => "SKO কেন্দ্রীয় কার্যালয়\nলেভেল-২, ২৫/২ লেক সার্কাস রোড\nকলাবাগান, ধানমন্ডি, ঢাকা-১২০৫\nবাংলাদেশ", 'body_en' => "SKO central office\nLevel 2, 25/2 Lake Circus Road\nKalabagan, Dhanmondi, Dhaka 1205\nBangladesh"]],
            ['title_bn' => 'যোগাযোগ নম্বর', 'title_en' => 'Contact number', 'settings' => ['group' => 'phone', 'phone' => '+8801700000000']],
            ['title_bn' => 'সদস্য সহায়তা নম্বর', 'title_en' => 'Member support number', 'settings' => ['group' => 'phone', 'phone' => '+8801700000001']],
            ['title_bn' => 'ইমেইল', 'title_en' => 'Email', 'settings' => ['group' => 'email', 'email' => 'info@sko.org.bd']],
            ['title_bn' => 'সহায়তার ইমেইল', 'title_en' => 'Support email', 'settings' => ['group' => 'email', 'email' => 'support@sko.org.bd']],
            ['title_bn' => 'অফিস সময়', 'title_en' => 'Office hours', 'settings' => ['group' => 'hours', 'body_bn' => "রবিবার - বৃহস্পতিবার\nসকাল ৯:৩০ - বিকাল ৫:৩০\nশুক্রবার ও সরকারি ছুটি বন্ধ", 'body_en' => "Sunday to Thursday\n9:30 AM to 5:30 PM\nClosed on Friday and public holidays"]],
            ['title_bn' => 'আমাদের বার্তা পাঠান', 'title_en' => 'Send us a message', 'subtitle_bn' => 'আপনার মতামত, পরামর্শ, অভিযোগ বা সহযোগিতার অনুরোধ নিচের ফর্মটি পূরণ করে পাঠান', 'subtitle_en' => 'Send your feedback, suggestions, complaints or requests for assistance using this form.', 'settings' => ['group' => 'form']],
            ['title_bn' => 'সাধারণ জিজ্ঞাসা', 'title_en' => 'General inquiry', 'settings' => ['group' => 'subject']],
            ['title_bn' => 'সদস্য সহায়তা', 'title_en' => 'Member support', 'settings' => ['group' => 'subject']],
            ['title_bn' => 'অভিযোগ', 'title_en' => 'Complaint', 'settings' => ['group' => 'subject']],
            ['title_bn' => 'অন্যান্য', 'title_en' => 'Other', 'settings' => ['group' => 'subject']],
            ['title_bn' => 'আমাদের অবস্থান', 'title_en' => 'Our location', 'link' => 'https://maps.google.com/?q=Lake+Circus+Rd,+Dhaka', 'settings' => ['group' => 'map', 'map_embed' => 'https://www.google.com/maps?q=Lake+Circus+Road,+Dhaka,+Bangladesh&output=embed']],
            ['title_bn' => 'আমাদের ওয়েবসাইট', 'title_en' => 'Our website', 'link' => 'https://www.sko.org.bd', 'settings' => ['group' => 'website']],
        ];
        foreach ($items as $index => $item) {
            WebsiteItem::create(['type' => 'contact', 'is_active' => true, 'sort_order' => $index + 1, ...$item]);
        }
    }
}
