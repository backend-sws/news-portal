<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\District;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class StateDistrictSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'name' => 'बिहार',
                'name_en' => 'Bihar',
                'is_featured' => true,
                'sort_order' => 1,
                'districts' => [
                    ['पटना', 'Patna', true],
                    ['गया', 'Gaya', true],
                    ['मुजफ्फरपुर', 'Muzaffarpur', true],
                    ['भागलपुर', 'Bhagalpur', true],
                    ['दरभंगा', 'Darbhanga', true],
                    ['पूर्णिया', 'Purnia', true],
                    ['अररिया', 'Araria', false],
                    ['अरवल', 'Arwal', false],
                    ['औरंगाबाद', 'Aurangabad', false],
                    ['बांका', 'Banka', false],
                    ['बेगूसराय', 'Begusarai', false],
                    ['भोजपुर', 'Bhojpur', false],
                    ['बक्सर', 'Buxar', false],
                    ['पूर्वी चंपारण', 'East Champaran', false],
                    ['गोपालगंज', 'Gopalganj', false],
                    ['जमुई', 'Jamui', false],
                    ['जहानाबाद', 'Jehanabad', false],
                    ['कैमूर', 'Kaimur', false],
                    ['कटिहार', 'Katihar', false],
                    ['खगड़िया', 'Khagaria', false],
                    ['किशनगंज', 'Kishanganj', false],
                    ['लखीसराय', 'Lakhisarai', false],
                    ['मधेपुरा', 'Madhepura', false],
                    ['मधुबनी', 'Madhubani', false],
                    ['मुंगेर', 'Munger', false],
                    ['नालंदा', 'Nalanda', false],
                    ['नवादा', 'Nawada', false],
                    ['रोहतास', 'Rohtas', false],
                    ['सहरसा', 'Saharsa', false],
                    ['समस्तीपुर', 'Samastipur', false],
                    ['सारण', 'Saran', false],
                    ['शेखपुरा', 'Sheikhpura', false],
                    ['शिवहर', 'Sheohar', false],
                    ['सीतामढ़ी', 'Sitamarhi', false],
                    ['सिवान', 'Siwan', false],
                    ['सुपौल', 'Supaul', false],
                    ['वैशाली', 'Vaishali', false],
                    ['पश्चिमी चंपारण', 'West Champaran', false],
                ],
            ],
            [
                'name' => 'झारखंड',
                'name_en' => 'Jharkhand',
                'is_featured' => true,
                'sort_order' => 2,
                'districts' => [
                    ['रांची', 'Ranchi', true],
                    ['धनबाद', 'Dhanbad', true],
                    ['जमशेदपुर', 'Jamshedpur', true],
                    ['बोकारो', 'Bokaro', true],
                    ['चतरा', 'Chatra', false],
                    ['देवघर', 'Deoghar', false],
                    ['दुमका', 'Dumka', false],
                    ['गढ़वा', 'Garhwa', false],
                    ['गिरिडीह', 'Giridih', false],
                    ['गोड्डा', 'Godda', false],
                    ['गुमला', 'Gumla', false],
                    ['हज़ारीबाग', 'Hazaribagh', false],
                    ['जामताड़ा', 'Jamtara', false],
                    ['खूंटी', 'Khunti', false],
                    ['कोडरमा', 'Koderma', false],
                    ['लातेहार', 'Latehar', false],
                    ['लोहरदगा', 'Lohardaga', false],
                    ['पाकुड़', 'Pakur', false],
                    ['पलामू', 'Palamu', false],
                    ['रामगढ़', 'Ramgarh', false],
                    ['साहिबगंज', 'Sahibganj', false],
                    ['सरायकेला खरसावां', 'Seraikela Kharsawan', false],
                    ['सिमडेगा', 'Simdega', false],
                    ['पश्चिमी सिंहभूम', 'West Singhbhum', false],
                ],
            ],
            [
                'name' => 'दिल्ली NCR',
                'name_en' => 'Delhi NCR',
                'is_featured' => false,
                'sort_order' => 3,
                'districts' => [
                    ['नई दिल्ली', 'New Delhi', false],
                    ['नोएडा', 'Noida', false],
                    ['गुरुग्राम', 'Gurugram', false],
                ],
            ],
            [
                'name' => 'उत्तर प्रदेश',
                'name_en' => 'Uttar Pradesh',
                'is_featured' => false,
                'sort_order' => 4,
                'districts' => [
                    ['लखनऊ', 'Lucknow', false],
                    ['वाराणसी', 'Varanasi', false],
                    ['गोरखपुर', 'Gorakhpur', false],
                    ['प्रयागराज', 'Prayagraj', false],
                ],
            ],
            [
                'name' => 'पश्चिम बंगाल',
                'name_en' => 'West Bengal',
                'is_featured' => false,
                'sort_order' => 5,
                'districts' => [
                    ['कोलकाता', 'Kolkata', false],
                    ['सिलीगुड़ी', 'Siliguri', false],
                ],
            ],
            [
                'name' => 'महाराष्ट्र',
                'name_en' => 'Maharashtra',
                'is_featured' => false,
                'sort_order' => 6,
                'districts' => [
                    ['मुंबई', 'Mumbai', false],
                    ['पुणे', 'Pune', false],
                ],
            ],
        ];

        foreach ($catalog as $stateData) {
            $state = State::query()->updateOrCreate(
                ['slug' => Str::slug($stateData['name_en'])],
                [
                    'name' => $stateData['name'],
                    'name_en' => $stateData['name_en'],
                    'is_featured' => $stateData['is_featured'],
                    'is_active' => true,
                    'sort_order' => $stateData['sort_order'],
                ]
            );

            foreach ($stateData['districts'] as $idx => $dist) {
                [$name, $nameEn, $isPopular] = $dist;
                District::query()->updateOrCreate(
                    ['slug' => Str::slug($nameEn)],
                    [
                        'state_id' => $state->id,
                        'name' => $name,
                        'name_en' => $nameEn,
                        'is_popular' => $isPopular,
                        'is_active' => true,
                        'sort_order' => $idx + 1,
                    ]
                );
            }
        }

        Cache::forget('news_portal.popular_districts');
        Cache::forget('news_portal.states_with_districts');
        Cache::forget('news_portal.homepage');
    }
}
