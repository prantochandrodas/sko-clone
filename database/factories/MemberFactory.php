<?php

namespace Database\Factories;

use App\Models\GeographicArea;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Member> */
class MemberFactory extends Factory
{
    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);
        [$firstBn, $firstEn] = fake()->randomElement($gender === 'male'
            ? [['আব্দুল', 'Abdul'], ['রফিকুল', 'Rafiqul'], ['শফিকুল', 'Shafiqul'], ['নুরুল', 'Nurul'], ['কামরুল', 'Kamrul'], ['আনিসুর', 'Anisur']]
            : [['ফারহানা', 'Farhana'], ['সালমা', 'Salma'], ['শামসুন', 'Shamsun'], ['রেহানা', 'Rehana'], ['নাসরিন', 'Nasrin'], ['সাবিনা', 'Sabina']]);
        [$lastBn, $lastEn] = fake()->randomElement($gender === 'male'
            ? [['ইসলাম', 'Islam'], ['হোসেন', 'Hossain'], ['রহমান', 'Rahman'], ['আহমেদ', 'Ahmed'], ['করিম', 'Karim']]
            : [['আক্তার', 'Akter'], ['খাতুন', 'Khatun'], ['বেগম', 'Begum'], ['পারভীন', 'Parvin'], ['নাহার', 'Nahar']]);
        $birthDate = fake()->dateTimeBetween('-58 years', '-25 years');
        $age = $birthDate->diff(new \DateTime)->y;
        $phone = fake()->randomElement(['013', '014', '015', '016', '017', '018', '019']).fake()->numerify('########');

        return [
            'member_code' => 'SKO-M-'.Str::upper((string) Str::ulid()),
            'name_bn' => ($gender === 'male' ? 'মো. ' : '').$firstBn.' '.$lastBn,
            'name_en' => ($gender === 'male' ? 'Md. ' : '').$firstEn.' '.$lastEn,
            'gender' => $gender, 'birth_date' => $birthDate->format('Y-m-d'),
            'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'father_name' => fake()->randomElement(['মো. আব্দুল করিম', 'মো. আব্দুর রহমান', 'মো. নুরুল ইসলাম', 'মো. আবুল হোসেন']),
            'mother_name' => fake()->randomElement(['সালমা বেগম', 'রহিমা খাতুন', 'সুফিয়া বেগম', 'আমেনা খাতুন']),
            'nid' => fake()->unique()->numerify('19###########'),
            'email' => fake()->unique()->numerify('teacher.employee.########@example.test'),
            'phone' => $phone, 'whatsapp' => $phone,
            'address' => 'কলেজপাড়া, ধানমন্ডি, ঢাকা, বাংলাদেশ',
            'permanent_address' => 'শিক্ষকপাড়া, সাভার, ঢাকা, বাংলাদেশ',
            'qualification' => fake()->randomElement(['বি.এড.', 'এম.এড.', 'স্নাতক', 'স্নাতকোত্তর']),
            'institution' => fake()->randomElement(['ঢাকা টিচার্স ট্রেনিং কলেজ', 'রাজশাহী টিচার্স ট্রেনিং কলেজ', 'চট্টগ্রাম টিচার্স ট্রেনিং কলেজ']),
            'workplace' => 'নমুনা মাধ্যমিক বিদ্যালয়, ঢাকা',
            'work_experience' => fake()->numberBetween(1, min(30, max(1, $age - 24))).' বছর',
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Member $member): void {
            $code = Member::codeFor($member->id);
            if ($member->member_code !== $code) {
                $member->member_code = $code;
                $member->saveQuietly();
            }
            if ($member->organization_id && ! $member->organizations()->whereKey($member->organization_id)->exists()) {
                $member->organizations()->attach($member->organization_id, ['member_type' => $member->member_type]);
            }
        });
    }

    public function locatedIn(GeographicArea $upazila, ?GeographicArea $metropolitan = null): static
    {
        $upazila->loadMissing('parent.parent');
        $district = $upazila->parent;
        $division = $district->parent;
        $address = $upazila->name_bn.', '.$district->name_bn.', '.$division->name_bn.', বাংলাদেশ';

        return $this->state(fn (): array => [
            'division_id' => $division->id, 'district_id' => $district->id,
            'upazila_id' => $upazila->id, 'metropolitan_id' => $metropolitan?->id,
            'address' => 'কলেজপাড়া, '.$address,
            'permanent_address' => 'শিক্ষকপাড়া, '.$address,
            'workplace' => 'নমুনা মাধ্যমিক বিদ্যালয়, '.$upazila->name_bn.', '.$district->name_bn,
        ]);
    }
}
