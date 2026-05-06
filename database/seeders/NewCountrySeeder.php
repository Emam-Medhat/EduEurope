<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class NewCountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            ['name_en' => 'Albania', 'name_ar' => 'ألبانيا', 'code' => 'AL', 'region' => 'Europe', 'tuition_currency' => 'ALL', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/al.png'],
            ['name_en' => 'Andorra', 'name_ar' => 'أندورا', 'code' => 'AD', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/ad.png'],
            ['name_en' => 'Austria', 'name_ar' => 'النمسا', 'code' => 'AT', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/at.png'],
            ['name_en' => 'Belarus', 'name_ar' => 'بيلاروسيا', 'code' => 'BY', 'region' => 'Europe', 'tuition_currency' => 'BYN', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/by.png'],
            ['name_en' => 'Belgium', 'name_ar' => 'بلجيكا', 'code' => 'BE', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/be.png'],
            ['name_en' => 'Bosnia and Herzegovina', 'name_ar' => 'البوسنة والهرسك', 'code' => 'BA', 'region' => 'Europe', 'tuition_currency' => 'BAM', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/ba.png'],
            ['name_en' => 'Bulgaria', 'name_ar' => 'بلغاريا', 'code' => 'BG', 'region' => 'Europe', 'tuition_currency' => 'BGN', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/bg.png'],
            ['name_en' => 'Croatia', 'name_ar' => 'كرواتيا', 'code' => 'HR', 'region' => 'Europe', 'tuition_currency' => 'HRK', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/hr.png'],
            ['name_en' => 'Cyprus', 'name_ar' => 'قبرص', 'code' => 'CY', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/cy.png'],
            ['name_en' => 'Czech Republic', 'name_ar' => 'جمهورية التشيك', 'code' => 'CZ', 'region' => 'Europe', 'tuition_currency' => 'CZK', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/cz.png'],
            ['name_en' => 'Denmark', 'name_ar' => 'الدنمارك', 'code' => 'DK', 'region' => 'Europe', 'tuition_currency' => 'DKK', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/dk.png'],
            ['name_en' => 'Estonia', 'name_ar' => 'إستونيا', 'code' => 'EE', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/ee.png'],
            ['name_en' => 'Finland', 'name_ar' => 'فنلندا', 'code' => 'FI', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/fi.png'],
            ['name_en' => 'France', 'name_ar' => 'فرنسا', 'code' => 'FR', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/fr.png'],
            ['name_en' => 'Germany', 'name_ar' => 'ألمانيا', 'code' => 'DE', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/de.png'],
            ['name_en' => 'Greece', 'name_ar' => 'اليونان', 'code' => 'GR', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/gr.png'],
            ['name_en' => 'Hungary', 'name_ar' => 'المجر', 'code' => 'HU', 'region' => 'Europe', 'tuition_currency' => 'HUF', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/hu.png'],
            ['name_en' => 'Iceland', 'name_ar' => 'آيسلندا', 'code' => 'IS', 'region' => 'Europe', 'tuition_currency' => 'ISK', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/is.png'],
            ['name_en' => 'Ireland', 'name_ar' => 'أيرلندا', 'code' => 'IE', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/ie.png'],
            ['name_en' => 'Italy', 'name_ar' => 'إيطاليا', 'code' => 'IT', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/it.png'],
            ['name_en' => 'Kosovo', 'name_ar' => 'كوسوفو', 'code' => 'XK', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/xk.png'],
            ['name_en' => 'Latvia', 'name_ar' => 'لاتفيا', 'code' => 'LV', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/lv.png'],
            ['name_en' => 'Liechtenstein', 'name_ar' => 'ليختنشتاين', 'code' => 'LI', 'region' => 'Europe', 'tuition_currency' => 'CHF', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/li.png'],
            ['name_en' => 'Lithuania', 'name_ar' => 'ليتوانيا', 'code' => 'LT', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/lt.png'],
            ['name_en' => 'Luxembourg', 'name_ar' => 'لوكسمبورغ', 'code' => 'LU', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/lu.png'],
            ['name_en' => 'Malta', 'name_ar' => 'مالطا', 'code' => 'MT', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/mt.png'],
            ['name_en' => 'Moldova', 'name_ar' => 'مولدوفا', 'code' => 'MD', 'region' => 'Europe', 'tuition_currency' => 'MDL', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/md.png'],
            ['name_en' => 'Monaco', 'name_ar' => 'موناكو', 'code' => 'MC', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/mc.png'],
            ['name_en' => 'Montenegro', 'name_ar' => 'الجبل الأسود', 'code' => 'ME', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/me.png'],
            ['name_en' => 'Netherlands', 'name_ar' => 'هولندا', 'code' => 'NL', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/nl.png'],
            ['name_en' => 'North Macedonia', 'name_ar' => 'مقدونيا الشمالية', 'code' => 'MK', 'region' => 'Europe', 'tuition_currency' => 'MKD', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/mk.png'],
            ['name_en' => 'Norway', 'name_ar' => 'النرويج', 'code' => 'NO', 'region' => 'Europe', 'tuition_currency' => 'NOK', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/no.png'],
            ['name_en' => 'Poland', 'name_ar' => 'بولندا', 'code' => 'PL', 'region' => 'Europe', 'tuition_currency' => 'PLN', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/pl.png'],
            ['name_en' => 'Portugal', 'name_ar' => 'البرتغال', 'code' => 'PT', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/pt.png'],
            ['name_en' => 'Romania', 'name_ar' => 'رومانيا', 'code' => 'RO', 'region' => 'Europe', 'tuition_currency' => 'RON', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/ro.png'],
            ['name_en' => 'Russia', 'name_ar' => 'روسيا', 'code' => 'RU', 'region' => 'Europe', 'tuition_currency' => 'RUB', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/ru.png'],
            ['name_en' => 'San Marino', 'name_ar' => 'سان مارينو', 'code' => 'SM', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/sm.png'],
            ['name_en' => 'Serbia', 'name_ar' => 'صربيا', 'code' => 'RS', 'region' => 'Europe', 'tuition_currency' => 'RSD', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/rs.png'],
            ['name_en' => 'Slovakia', 'name_ar' => 'سلوفاكيا', 'code' => 'SK', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/sk.png'],
            ['name_en' => 'Slovenia', 'name_ar' => 'سلوفينيا', 'code' => 'SI', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/si.png'],
            ['name_en' => 'Spain', 'name_ar' => 'إسبانيا', 'code' => 'ES', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/es.png'],
            ['name_en' => 'Sweden', 'name_ar' => 'السويد', 'code' => 'SE', 'region' => 'Europe', 'tuition_currency' => 'SEK', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/se.png'],
            ['name_en' => 'Switzerland', 'name_ar' => 'سويسرا', 'code' => 'CH', 'region' => 'Europe', 'tuition_currency' => 'CHF', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/ch.png'],
            ['name_en' => 'Ukraine', 'name_ar' => 'أوكرانيا', 'code' => 'UA', 'region' => 'Europe', 'tuition_currency' => 'UAH', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/ua.png'],
            ['name_en' => 'United Kingdom', 'name_ar' => 'المملكة المتحدة', 'code' => 'GB', 'region' => 'Europe', 'tuition_currency' => 'GBP', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/gb.png'],
            ['name_en' => 'Vatican City', 'name_ar' => 'الفاتيكان', 'code' => 'VA', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/va.png'],
            ['name_en' => 'United States', 'name_ar' => 'الولايات المتحدة', 'code' => 'US', 'region' => 'North America', 'tuition_currency' => 'USD', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/us.png'],
            ['name_en' => 'Turkey', 'name_ar' => 'تركيا', 'code' => 'TR', 'region' => 'Asia', 'tuition_currency' => 'TRY', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/tr.png'],
            ['name_en' => 'Canada', 'name_ar' => 'كندا', 'code' => 'CA', 'region' => 'North America', 'tuition_currency' => 'CAD', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/ca.png'],
            ['name_en' => 'Australia', 'name_ar' => 'أستراليا', 'code' => 'AU', 'region' => 'Oceania', 'tuition_currency' => 'AUD', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/au.png'],
            ['name_en' => 'Japan', 'name_ar' => 'اليابان', 'code' => 'JP', 'region' => 'Asia', 'tuition_currency' => 'JPY', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/jp.png'],
            ['name_en' => 'South Korea', 'name_ar' => 'كوريا الجنوبية', 'code' => 'KR', 'region' => 'Asia', 'tuition_currency' => 'KRW', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/kr.png'],
            ['name_en' => 'China', 'name_ar' => 'الصين', 'code' => 'CN', 'region' => 'Asia', 'tuition_currency' => 'CNY', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/cn.png'],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}
