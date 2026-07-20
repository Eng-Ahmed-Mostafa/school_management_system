<?php

namespace Database\Seeders;

use App\Models\Nationalitie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class NationalitieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Nationalitie::truncate();
        Schema::enableForeignKeyConstraints();

        $nationalities = [
            [
                'en' => 'Afghan',
                'ar' => 'أفغاني'
            ],
            [
                'en' => 'Albanian',
                'ar' => 'ألباني'
            ],
            [
                'en' => 'Algerian',
                'ar' => 'جزائري'
            ],
            [
                'en' => 'American',
                'ar' => 'أمريكي'
            ],
            [
                'en' => 'Andorran',
                'ar' => 'أندوري'
            ],
            [
                'en' => 'Angolan',
                'ar' => 'أنغولي'
            ],
            [
                'en' => 'Antiguans',
                'ar' => 'أنتيغوي'
            ],
            [
                'en' => 'Argentinean',
                'ar' => 'أرجنتيني'
            ],
            [
                'en' => 'Armenian',
                'ar' => 'أرميني'
            ],
            [
                'en' => 'Australian',
                'ar' => 'أسترالي'
            ],
            [
                'en' => 'Austrian',
                'ar' => 'نمساوي'
            ],
            [
                'en' => 'Azerbaijani',
                'ar' => 'أذربيجاني'
            ],
            [
                'en' => 'Bahamian',
                'ar' => 'باهاماسي'
            ],
            [
                'en' => 'Bahraini',
                'ar' => 'بحريني'
            ],
            [
                'en' => 'Bangladeshi',
                'ar' => 'بنغلاديشي'
            ],
            [
                'en' => 'Barbadian',
                'ar' => 'بربادوسي'
            ],
            [
                'en' => 'Barbudans',
                'ar' => 'باربودي'
            ],
            [
                'en' => 'Batswana',
                'ar' => 'باتسواني'
            ],
            [
                'en' => 'Belarusian',
                'ar' => 'بيلاروسي'
            ],
            [
                'en' => 'Belgian',
                'ar' => 'بلجيكي'
            ],
            [
                'en' => 'Belizean',
                'ar' => 'بيليزي'
            ],
            [
                'en' => 'Beninese',
                'ar' => 'بنيني'
            ],
            [
                'en' => 'Bhutanese',
                'ar' => 'بوتاني'
            ],
            [
                'en' => 'Bolivian',
                'ar' => 'بوليفي'
            ],
            [
                'en' => 'Bosnian',
                'ar' => 'بوسني'
            ],
            [
                'en' => 'Brazilian',
                'ar' => 'برازيلي'
            ],
            [
                'en' => 'British',
                'ar' => 'بريطاني'
            ],
            [
                'en' => 'Bruneian',
                'ar' => 'بروني'
            ],
            [
                'en' => 'Bulgarian',
                'ar' => 'بلغاري'
            ],
            [
                'en' => 'Burkinabe',
                'ar' => 'بوركيني'
            ],
            [
                'en' => 'Burmese',
                'ar' => 'بورمي'
            ],
            [
                'en' => 'Burundian',
                'ar' => 'بوروندي'
            ],
            [
                'en' => 'Cambodian',
                'ar' => 'كمبودي'
            ],
            [
                'en' => 'Cameroonian',
                'ar' => 'كاميروني'
            ],
            [
                'en' => 'Canadian',
                'ar' => 'كندي'
            ],
            [
                'en' => 'Cape Verdean',
                'ar' => 'الرأس الأخضر'
            ],
            [
                'en' => 'Central African',
                'ar' => 'أفريقي مركزي'
            ],
            [
                'en' => 'Chadian',
                'ar' => 'تشادي'
            ],
            [
                'en' => 'Chilean',
                'ar' => 'تشيلي'
            ],
            [
                'en' => 'Chinese',
                'ar' => 'صيني'
            ],
            [
                'en' => 'Colombian',
                'ar' => 'كولومبي'
            ],
            [
                'en' => 'Comoran',
                'ar' => 'قمر'
            ],
            [
                'en' => 'Congolese',
                'ar' => 'كونغولي'
            ],
            [
                'en' => 'Costa Rican',
                'ar' => 'كوستاريكي'
            ],
            [
                'en' => 'Croatian',
                'ar' => 'كرواتي'
            ],
            [
                'en' => 'Cuban',
                'ar' => 'كوبي'
            ],
            [
                'en' => 'Cypriot',
                'ar' => 'قبرصي'
            ],
            [
                'en' => 'Czech',
                'ar' => 'تشيكي'
            ],
            [
                'en' => 'Danish',
                'ar' => 'دنماركي'
            ],
            [
                'en' => 'Djibouti',
                'ar' => 'جيبوتي'
            ],
            [
                'en' => 'Dominican',
                'ar' => 'دومينيكي'
            ],
            [
                'en' => 'Dutch',
                'ar' => 'هولندي'
            ],
            [
                'en' => 'East Timorese',
                'ar' => 'تيموري شرقي'
            ],
            [
                'en' => 'Ecuadorean',
                'ar' => 'إكوادوري'
            ],
            [
                'en' => 'Egyptian',
                'ar' => 'مصري'
            ],
            [
                'en' => 'Emirian',
                'ar' => 'إماراتي'
            ],
            [
                'en' => 'Equatorial Guinean',
                'ar' => 'غيني استوائي'
            ],
            [
                'en' => 'Eritrean',
                'ar' => 'إريتري'
            ],
            [
                'en' => 'Estonian',
                'ar' => 'إستوني'
            ],
            [
                'en' => 'Ethiopian',
                'ar' => 'أثيوبي'
            ],
            [
                'en' => 'Fijian',
                'ar' => 'فيجي'
            ],
            [
                'en' => 'Filipino',
                'ar' => 'فلبيني'
            ],
            [
                'en' => 'Finnish',
                'ar' => 'فنلندي'
            ],
            [
                'en' => 'French',
                'ar' => 'فرنسي'
            ],
            [
                'en' => 'Gabonese',
                'ar' => 'غابوني'
            ],
            [
                'en' => 'Gambian',
                'ar' => 'غامبي'
            ],
            [
                'en' => 'Georgian',
                'ar' => 'جورجي'
            ],
            [
                'en' => 'German',
                'ar' => 'ألماني'
            ],
            [
                'en' => 'Ghanaian',
                'ar' => 'غاني'
            ],
            [
                'en' => 'Greek',
                'ar' => 'يوناني'
            ],
            [
                'en' => 'Grenadian',
                'ar' => 'غرينادي'
            ],
            [
                'en' => 'Guatemalan',
                'ar' => 'غواتيمالي'
            ],
            [
                'en' => 'Guinea-Bissauan',
                'ar' => 'غيني بيساو'
            ],
            [
                'en' => 'Guinean',
                'ar' => 'غيني'
            ],
            [
                'en' => 'Guyanese',
                'ar' => 'غياني'
            ],
            [
                'en' => 'Haitian',
                'ar' => 'هايتي'
            ],
            [
                'en' => 'Herzegovinian',
                'ar' => 'هيرتسغوفيني'
            ],
            [
                'en' => 'Honduran',
                'ar' => 'هندوراسي'
            ],
            [
                'en' => 'Hungarian',
                'ar' => 'هنغاري'
            ],
            [
                'en' => 'I-Kiribati',
                'ar' => 'كيريباتي'
            ],
            [
                'en' => 'Icelander',
                'ar' => 'أيسلندي'
            ],
            [
                'en' => 'Indian',
                'ar' => 'هندي'
            ],
            [
                'en' => 'Indonesian',
                'ar' => 'إندونيسي'
            ],
            [
                'en' => 'Iranian',
                'ar' => 'إيراني'
            ],
            [
                'en' => 'Iraqi',
                'ar' => 'عراقي'
            ],
            [
                'en' => 'Irish',
                'ar' => 'أيرلندي'
            ],
            [
                'en' => 'Israeli',
                'ar' => 'إسرائيلي'
            ],
            [
                'en' => 'Italian',
                'ar' => 'إيطالي'
            ],
            [
                'en' => 'Ivorian',
                'ar' => 'إيفواري'
            ],
            [
                'en' => 'Jamaican',
                'ar' => 'جامايكي'
            ],
            [
                'en' => 'Japanese',
                'ar' => 'ياباني'
            ],
            [
                'en' => 'Jordanian',
                'ar' => 'أردني'
            ],
            [
                'en' => 'Kazakhstani',
                'ar' => 'كازاخستاني'
            ],
            [
                'en' => 'Kenyan',
                'ar' => 'كيني'
            ],
            [
                'en' => 'Kittian and Nevisian',
                'ar' => 'كيتّي ونيفيسي'
            ],
            [
                'en' => 'Kuwaiti',
                'ar' => 'كويتي'
            ],
            [
                'en' => 'Kyrgyz',
                'ar' => 'قيرغيزي'
            ],
            [
                'en' => 'Laotian',
                'ar' => 'لاوسي'
            ],
            [
                'en' => 'Latvian',
                'ar' => 'لاتفي'
            ],
            [
                'en' => 'Lebanese',
                'ar' => 'لبناني'
            ],
            [
                'en' => 'Liberian',
                'ar' => 'ليبيري'
            ],
            [
                'en' => 'Libyan',
                'ar' => 'ليبي'
            ],
            [
                'en' => 'Liechtensteiner',
                'ar' => 'ليختنشتايني'
            ],
            [
                'en' => 'Lithuanian',
                'ar' => 'ليتواني'
            ],
            [
                'en' => 'Luxembourger',
                'ar' => 'لوكسمبورغي'
            ],
            [
                'en' => 'Macedonian',
                'ar' => 'مقدوني'
            ],
            [
                'en' => 'Malagasy',
                'ar' => 'مدغشقري'
            ],
            [
                'en' => 'Malawian',
                'ar' => 'مالاوي'
            ],
            [
                'en' => 'Malaysian',
                'ar' => 'ماليزيا'
            ],
            [
                'en' => 'Maldivian',
                'ar' => 'مالديفي'
            ],
            [
                'en' => 'Malian',
                'ar' => 'مالي'
            ],
            [
                'en' => 'Maltese',
                'ar' => 'مالطي'
            ],
            [
                'en' => 'Marshallese',
                'ar' => 'مارشالي'
            ],
            [
                'en' => 'Mauritanian',
                'ar' => 'موريتاني'
            ],
            [
                'en' => 'Mauritian',
                'ar' => 'موريشي'
            ],
            [
                'en' => 'Mexican',
                'ar' => 'مكسيكي'
            ],
            [
                'en' => 'Micronesian',
                'ar' => 'ميكرونيزي'
            ],
            [
                'en' => 'Moldovan',
                'ar' => 'مولدافي'
            ],
            [
                'en' => 'Monacan',
                'ar' => 'موناكي'
            ],
            [
                'en' => 'Mongolian',
                'ar' => 'منغولي'
            ],
            [
                'en' => 'Moroccan',
                'ar' => 'مغربي'
            ],
            [
                'en' => 'Mosotho',
                'ar' => 'موسوتو'
            ],
            [
                'en' => 'Motswana',
                'ar' => 'موتسوانا'
            ],
            [
                'en' => 'Mozambican',
                'ar' => 'موزمبيقي'
            ],
            [
                'en' => 'Namibian',
                'ar' => 'ناميبي'
            ],
            [
                'en' => 'Nauruan',
                'ar' => 'ناوروي'
            ],
            [
                'en' => 'Nepalese',
                'ar' => 'نيبالي'
            ],
            [
                'en' => 'New Zealander',
                'ar' => 'نيوزيلندي'
            ],
            [
                'en' => 'Ni-Vanuatu',
                'ar' => 'ني فانواتو'
            ],
            [
                'en' => 'Nicaraguan',
                'ar' => 'نيكاراغوي'
            ],
            [
                'en' => 'Nigerian',
                'ar' => 'نيجيري'
            ],
            [
                'en' => 'Nigerien',
                'ar' => 'نيجري'
            ],
            [
                'en' => 'North Korean',
                'ar' => 'كوري شمالي'
            ],
            [
                'en' => 'Northern Irish',
                'ar' => 'أيرلندي شمالي'
            ],
            [
                'en' => 'Norwegian',
                'ar' => 'نرويجي'
            ],
            [
                'en' => 'Omani',
                'ar' => 'عماني'
            ],
            [
                'en' => 'Pakistani',
                'ar' => 'باكستاني'
            ],
            [
                'en' => 'Palauan',
                'ar' => 'بالاوي'
            ],
            [
                'en' => 'Panamanian',
                'ar' => 'بنمي'
            ],
            [
                'en' => 'Papua New Guinean',
                'ar' => 'بابوا غينيا الجديدة'
            ],
            [
                'en' => 'Paraguayan',
                'ar' => 'باراغواي'
            ],
            [
                'en' => 'Peruvian',
                'ar' => 'بيروفي'
            ],
            [
                'en' => 'Polish',
                'ar' => 'بولندي'
            ],
            [
                'en' => 'Portuguese',
                'ar' => 'برتغالي'
            ],
            [
                'en' => 'Qatari',
                'ar' => 'قطري'
            ],
            [
                'en' => 'Romanian',
                'ar' => 'روماني'
            ],
            [
                'en' => 'Russian',
                'ar' => 'روسي'
            ],
            [
                'en' => 'Rwandan',
                'ar' => 'رواندي'
            ],
            [
                'en' => 'Saint Lucian',
                'ar' => 'سانت لوسيان'
            ],
            [
                'en' => 'Salvadoran',
                'ar' => 'سلفادوري'
            ],
            [
                'en' => 'Samoan',
                'ar' => 'ساموي'
            ],
            [
                'en' => 'San Marinese',
                'ar' => 'سان مارينيز'
            ],
            [
                'en' => 'Sao Tomean',
                'ar' => 'ساو تومي'
            ],
            [
                'en' => 'Saudi',
                'ar' => 'سعودي'
            ],
            [
                'en' => 'Scottish',
                'ar' => 'اسكتلندي'
            ],
            [
                'en' => 'Senegalese',
                'ar' => 'سنغالي'
            ],
            [
                'en' => 'Serbian',
                'ar' => 'صربي'
            ],
            [
                'en' => 'Seychellois',
                'ar' => 'سيشلي'
            ],
            [
                'en' => 'Sierra Leonean',
                'ar' => 'سيراليوني'
            ],
            [
                'en' => 'Singaporean',
                'ar' => 'سنغافوري'
            ],
            [
                'en' => 'Slovakian',
                'ar' => 'سلوفاكي'
            ],
            [
                'en' => 'Slovenian',
                'ar' => 'سلوفيني'
            ],
            [
                'en' => 'Solomon Islander',
                'ar' => 'جزر سليمان'
            ],
            [
                'en' => 'Somali',
                'ar' => 'صومالي'
            ],
            [
                'en' => 'South African',
                'ar' => 'جنوب أفريقي'
            ],
            [
                'en' => 'South Korean',
                'ar' => 'كوري جنوبي'
            ],
            [
                'en' => 'Spanish',
                'ar' => 'إسباني'
            ],
            [
                'en' => 'Sri Lankan',
                'ar' => 'سريلانكي'
            ],
            [
                'en' => 'Sudanese',
                'ar' => 'سوداني'
            ],
            [
                'en' => 'Surinamer',
                'ar' => 'سورينامي'
            ],
            [
                'en' => 'Swazi',
                'ar' => 'سوازيلاندي'
            ],
            [
                'en' => 'Swedish',
                'ar' => 'سويدي'
            ],
            [
                'en' => 'Swiss',
                'ar' => 'سويسري'
            ],
            [
                'en' => 'Syrian',
                'ar' => 'سوري'
            ],
            [
                'en' => 'Taiwanese',
                'ar' => 'تايواني'
            ],
            [
                'en' => 'Tajik',
                'ar' => 'طاجيكي'
            ],
            [
                'en' => 'Tanzanian',
                'ar' => 'تنزاني'
            ],
            [
                'en' => 'Thai',
                'ar' => 'تايلاندي'
            ],
            [
                'en' => 'Togolese',
                'ar' => 'توغولي'
            ],
            [
                'en' => 'Tongan',
                'ar' => 'تونغي'
            ],
            [
                'en' => 'Trinidadian or Tobagonian',
                'ar' => 'ترينيدادي أو توباغوني'
            ],
            [
                'en' => 'Tunisian',
                'ar' => 'تونسي'
            ],
            [
                'en' => 'Turkish',
                'ar' => 'تركي'
            ],
            [
                'en' => 'Tuvaluan',
                'ar' => 'توفالوي'
            ],
            [
                'en' => 'Ugandan',
                'ar' => 'أوغندي'
            ],
            [
                'en' => 'Ukrainian',
                'ar' => 'أوكراني'
            ],
            [
                'en' => 'Uruguayan',
                'ar' => 'أوروغواي'
            ],
            [
                'en' => 'Uzbekistani',
                'ar' => 'أوزبكي'
            ],
            [
                'en' => 'Venezuelan',
                'ar' => 'فنزويلي'
            ],
            [
                'en' => 'Vietnamese',
                'ar' => 'فيتنامي'
            ],
            [
                'en' => 'Welsh',
                'ar' => 'ويلزي'
            ],
            [
                'en' => 'Yemenite',
                'ar' => 'يمني'
            ],
            [
                'en' => 'Zambian',
                'ar' => 'زامبي'
            ],
            [
                'en' => 'Zimbabwean',
                'ar' => 'زيمبابوي'
            ]
        ];

        foreach ($nationalities as $nationality) {
            Nationalitie::create([
                'name' => json_encode($nationality)
            ]);
        }
    }
}
