<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;
use App\Models\Country;
use App\Models\Degree;
use Illuminate\Support\Str;

class InternationalScholarshipsSeeder extends Seeder
{
    public function run(): void
    {
        $scholarships = [
            [
                'title' => 'Rhodes Scholarship',
                'description' => 'Oldest international scholarship — study at Oxford University. Covers tuition, accommodation, travel, and living allowance. For leaders with academic excellence.',
                'description_ar' => 'أقدم منحة دولية - الدراسة في جامعة أكسفورد. تغطي الرسوم والسكن والسفر وبدل المعيشة. للقادة مع التميز الأكاديمي.',
                'provider_name' => 'Rhodes Trust',
                'funding_type' => 'full',
                'country_name' => 'United Kingdom',
                'degree_name' => 'Master',
                'total_value' => 70000,
                'application_deadline' => '2026-10-15',
                'application_link' => 'https://www.rhodeshouse.ox.ac.uk/scholarships/apply',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Gates Cambridge Scholarship',
                'description' => 'Full-cost scholarship to study at University of Cambridge. Covers tuition, accommodation, travel, and living expenses.',
                'description_ar' => 'منحة تغطية التكاليف الكاملة للدراسة في جامعة كامبريدج. تغطي الرسوم والسكن والسفر وتكاليف المعيشة.',
                'provider_name' => 'Bill & Melinda Gates Foundation',
                'funding_type' => 'full',
                'country_name' => 'United Kingdom',
                'degree_name' => 'PhD',
                'total_value' => 80000,
                'application_deadline' => '2026-12-01',
                'application_link' => 'https://www.gatescambridge.org/apply',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Chevening Scholarship',
                'description' => 'UK government\'s global scholarship program, offering future leaders the opportunity to study in the UK.',
                'description_ar' => 'برنامج المنح العالمي للحكومة البريطانية، الذي يقدم للقادة المستقبليين فرصة للدراسة في المملكة المتحدة.',
                'provider_name' => 'UK Foreign, Commonwealth and Development Office',
                'funding_type' => 'full',
                'country_name' => 'United Kingdom',
                'degree_name' => 'Master',
                'total_value' => 60000,
                'application_deadline' => '2026-11-07',
                'application_link' => 'https://www.chevening.org/scholarships/',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Commonwealth Scholarship',
                'description' => 'Scholarships for citizens of Commonwealth countries to study in the UK.',
                'description_ar' => 'منح لمواطني دول الكومنولث للدراسة في المملكة المتحدة.',
                'provider_name' => 'Commonwealth Scholarship Commission',
                'funding_type' => 'full',
                'country_name' => 'United Kingdom',
                'degree_name' => 'Master',
                'total_value' => 55000,
                'application_deadline' => '2026-12-15',
                'application_link' => 'https://cscuk.fcdo.gov.uk/scholarships/',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Fulbright Program',
                'description' => 'U.S. government scholarship program for international students to study in the United States.',
                'description_ar' => 'برنامج المنح الحكومي الأمريكي للطلاب الدوليين للدراسة في الولايات المتحدة.',
                'provider_name' => 'U.S. Department of State',
                'funding_type' => 'full',
                'country_name' => 'United States',
                'degree_name' => 'Master',
                'total_value' => 75000,
                'application_deadline' => '2026-10-15',
                'application_link' => 'https://foreign.fulbrightonline.org/',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'DAAD Scholarship (Germany)',
                'description' => 'Most generous scholarship for studying in Germany — covers fees (often free) + monthly stipend €861–€1,200 + health insurance + travel costs.',
                'description_ar' => 'أكثر المنح سخاءً للدراسة في ألمانيا — يشمل الرسوم (غالباً مجانية) + مكافأة شهرية €861–€1,200 + تأمين صحي + رسوم سفر.',
                'provider_name' => 'German Academic Exchange Service (DAAD)',
                'funding_type' => 'full',
                'country_name' => 'Germany',
                'degree_name' => 'Master',
                'total_value' => 45000,
                'application_deadline' => '2026-08-30',
                'application_link' => 'https://www.daad.de',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Eiffel Excellence Scholarship (France)',
                'description' => 'French government scholarship for Master\'s and PhD programs — covers fees + monthly stipend €1,181 (Master) / €1,400 (PhD) + accommodation + health.',
                'description_ar' => 'منحة حكومة فرنسا للماجستير والدكتوراه — تشمل الرسوم + مكافأة شهرية €1,181 (ماجستير) / €1,400 (دكتوراه) + إقامة + صحة.',
                'provider_name' => 'French Ministry for Europe and Foreign Affairs',
                'funding_type' => 'full',
                'country_name' => 'France',
                'degree_name' => 'Master',
                'total_value' => 40000,
                'application_deadline' => '2026-01-10',
                'application_link' => 'https://www.campusfrance.org',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Erasmus+ Scholarship',
                'description' => 'European Union scholarship for studying in European countries — covers fee waiver + monthly stipend €200–€700 depending on country.',
                'description_ar' => 'منحة الاتحاد الأوروبي للدراسة في الدول الأوروبية — تشمل إعفاء من الرسوم + منحة شهرية €200–€700 حسب الدولة.',
                'provider_name' => 'European Commission',
                'funding_type' => 'partial',
                'country_name' => 'Netherlands',
                'degree_name' => 'Master',
                'total_value' => 15000,
                'application_deadline' => '2026-03-01',
                'application_link' => 'https://erasmus-plus.ec.europa.eu',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Swedish Institute (SI) Scholarship',
                'description' => 'Swedish government scholarship for Master\'s studies in Sweden — covers fees + living expenses ~SEK 11,000/month + travel + insurance.',
                'description_ar' => 'منحة الحكومة السويدية لدراسة الماجستير في السويد — تشمل الرسوم + نفقات المعيشة ~SEK 11,000/شهر + سفر + تأمين.',
                'provider_name' => 'Swedish Institute',
                'funding_type' => 'full',
                'country_name' => 'Sweden',
                'degree_name' => 'Master',
                'total_value' => 50000,
                'application_deadline' => '2026-02-15',
                'application_link' => 'https://si.se',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Swiss Government Excellence Scholarship',
                'description' => 'For graduate studies and research in Switzerland — covers fees (very low) + monthly stipend CHF 1,920 + accommodation + health insurance.',
                'description_ar' => 'للدراسات العليا والبحث العلمي في سويسرا — تشمل الرسوم (منخفضة جداً) + مكافأة CHF 1,920/شهر + إقامة + تأمين صحي.',
                'provider_name' => 'Swiss Federal Commission for Scholarships',
                'funding_type' => 'full',
                'country_name' => 'Switzerland',
                'degree_name' => 'PhD',
                'total_value' => 60000,
                'application_deadline' => '2026-09-30',
                'application_link' => 'https://www.sbfi.admin.ch/scholarships',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Stipendium Hungaricum',
                'description' => 'Hungarian government scholarship for Bachelor, Master, and PhD — covers fees + accommodation + monthly stipend HUF 40,000–140,000 + insurance.',
                'description_ar' => 'منحة الحكومة الهنغارية للبكالوريوس والماجستير والدكتوراه — تشمل الرسوم + الإقامة + مكافأة شهرية HUF 40,000–140,000 + تأمين.',
                'provider_name' => 'Hungarian Government',
                'funding_type' => 'full',
                'country_name' => 'Hungary',
                'degree_name' => 'Master',
                'total_value' => 35000,
                'application_deadline' => '2026-01-31',
                'application_link' => 'https://stipendiumhungaricum.hu',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Türkiye Scholarships (YTB)',
                'description' => 'Turkish government scholarship for Bachelor, Master, and PhD — covers fees + accommodation + monthly stipend $200–$700 + flights + insurance + language course.',
                'description_ar' => 'منحة الحكومة التركية للبكالوريوس والماجستير والدكتوراه — تشمل الرسوم + الإقامة + مكافأة شهرية $200–$700 + تذاكر سفر + تأمين + دورة لغة.',
                'provider_name' => 'Presidency for Turks Abroad and Related Communities (YTB)',
                'funding_type' => 'full',
                'country_name' => 'Turkey',
                'degree_name' => 'Master',
                'total_value' => 40000,
                'application_deadline' => '2026-02-20',
                'application_link' => 'https://www.turkiyeburslari.gov.tr',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Russian Government Scholarship',
                'description' => 'Study in Russia with full government funding — covers fees + university accommodation + monthly stipend 1,500–7,000 rubles.',
                'description_ar' => 'الدراسة في روسيا بتمويل كامل من الحكومة — تشمل الرسوم + الإقامة في سكن الجامعة + مكافأة شهرية 1,500–7,000 روبل.',
                'provider_name' => 'Russian Ministry of Education and Science',
                'funding_type' => 'full',
                'country_name' => 'Russia',
                'degree_name' => 'Master',
                'total_value' => 25000,
                'application_deadline' => '2026-03-15',
                'application_link' => 'https://education-in-russia.com',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Chinese Government Scholarship (CSC)',
                'description' => 'Study in China with full Chinese government funding — covers fees + accommodation + monthly stipend ¥2,500–¥3,500 + visa + insurance.',
                'description_ar' => 'الدراسة في الصين بتمويل كامل من الحكومة الصينية — تشمل الرسوم + الإقامة + مكافأة شهرية ¥2,500–¥3,500 + تأشيرة + تأمين.',
                'provider_name' => 'China Scholarship Council (CSC)',
                'funding_type' => 'full',
                'country_name' => 'China',
                'degree_name' => 'Master',
                'total_value' => 30000,
                'application_deadline' => '2026-04-30',
                'application_link' => 'https://www.csc.edu.cn',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'VLIR-UOS Scholarship',
                'description' => 'Belgian development cooperation scholarship for students from developing countries — covers fees + travel + accommodation + living expenses.',
                'description_ar' => 'منحة التعاون التنموي البلجيكي لطلاب الدول النامية — تشمل الرسوم + تذاكر سفر + إقامة + نفقات المعيشة.',
                'provider_name' => 'VLIR-UOS',
                'funding_type' => 'full',
                'country_name' => 'Belgium',
                'degree_name' => 'Master',
                'total_value' => 45000,
                'application_deadline' => '2026-02-10',
                'application_link' => 'https://www.vliruos.be',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Holland Scholarship',
                'description' => '€5,000 one-time scholarship for international students from outside the EU at Dutch universities.',
                'description_ar' => 'منحة €5,000 لمرة واحدة للطلاب الدوليين من خارج الاتحاد الأوروبي في الجامعات الهولندية.',
                'provider_name' => 'Dutch Ministry of Education, Culture and Science',
                'funding_type' => 'partial',
                'country_name' => 'Netherlands',
                'degree_name' => 'Bachelor',
                'total_value' => 5000,
                'application_deadline' => '2026-05-01',
                'application_link' => 'https://www.studyinholland.nl',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'OeAD Ernst Mach Scholarship',
                'description' => 'Austrian government scholarship for Master\'s and PhD — monthly stipend €1,050 + additional allowance + travel costs.',
                'description_ar' => 'منحة الحكومة النمساوية للماجستير والدكتوراه — مكافأة شهرية €1,050 + بدل إضافي + رسوم سفر.',
                'provider_name' => 'Austrian Agency for International Cooperation in Education & Research (OeAD)',
                'funding_type' => 'full',
                'country_name' => 'Austria',
                'degree_name' => 'Master',
                'total_value' => 40000,
                'application_deadline' => '2026-03-01',
                'application_link' => 'https://oead.at',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'NAWA Scholarship',
                'description' => 'Polish National Agency for Academic Exchange scholarship — monthly stipend PLN 1,650 for study and research in Poland.',
                'description_ar' => 'منحة الوكالة الوطنية البولندية للتبادل الأكاديمي — مكافأة شهرية PLN 1,650 للدراسة والبحث في بولندا.',
                'provider_name' => 'Polish National Agency for Academic Exchange (NAWA)',
                'funding_type' => 'partial',
                'country_name' => 'Poland',
                'degree_name' => 'Master',
                'total_value' => 15000,
                'application_deadline' => '2026-04-15',
                'application_link' => 'https://nawa.gov.pl',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Visegrad Fund Scholarship',
                'description' => 'Academic mobility between V4 countries (Czech, Poland, Hungary, Slovakia) — scholarships for Bachelor, Master, PhD and research periods.',
                'description_ar' => 'التنقل الأكاديمي بين دول V4 الأربع — منح للبكالوريوس والماجستير والدكتوراه وفترات البحث.',
                'provider_name' => 'International Visegrad Fund',
                'funding_type' => 'partial',
                'country_name' => 'Czech Republic',
                'degree_name' => 'Master',
                'total_value' => 12000,
                'application_deadline' => '2026-01-15',
                'application_link' => 'https://www.visegradfund.org',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Erasmus Mundus Joint Masters',
                'description' => 'EU-funded joint Master\'s programs across multiple European universities — covers fees + travel + insurance + living expenses ~€1,000/month.',
                'description_ar' => 'برامج ماجستير مشتركة ممولة من الاتحاد الأوروبي عبر جامعات أوروبية متعددة — تشمل الرسوم + سفر + تأمين + نفقات معيشة ~€1,000/شهر.',
                'provider_name' => 'European Education and Culture Executive Agency (EACEA)',
                'funding_type' => 'full',
                'country_name' => 'France',
                'degree_name' => 'Master',
                'total_value' => 60000,
                'application_deadline' => '2026-02-28',
                'application_link' => 'https://www.eacea.ec.europa.eu/erasmus-mundus',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Romanian Government Scholarship',
                'description' => 'Romanian government scholarships for foreign students — covers fees + accommodation + monthly stipend for studies in Romania.',
                'description_ar' => 'منح حكومة رومانيا للطلاب الأجانب — تشمل الرسوم + الإقامة + مكافأة شهرية للدراسة في رومانيا.',
                'provider_name' => 'Romanian Ministry of Foreign Affairs',
                'funding_type' => 'full',
                'country_name' => 'Romania',
                'degree_name' => 'Master',
                'total_value' => 20000,
                'application_deadline' => '2026-03-20',
                'application_link' => 'https://www.studyinromania.gov.ro',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Slovak National Scholarship Programme',
                'description' => 'Slovak government scholarship for international students — monthly stipend €300–€420 for study or research periods in Slovakia.',
                'description_ar' => 'منحة الحكومة السلوفاكية للطلاب الدوليين — مكافأة شهرية €300–€420 لفترات الدراسة أو البحث في سلوفاكيا.',
                'provider_name' => 'Slovak Academic Information Agency (SAIA)',
                'funding_type' => 'partial',
                'country_name' => 'Slovakia',
                'degree_name' => 'Master',
                'total_value' => 8000,
                'application_deadline' => '2026-10-31',
                'application_link' => 'https://www.scholarships.sk',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'CEEPUS Scholarship',
                'description' => 'Central/Eastern European exchange program across 16 countries — monthly stipend for mobility periods between participating universities.',
                'description_ar' => 'برنامج التبادل الأوروبي الوسطي عبر 16 دولة — مكافأة شهرية لفترات التبادل بين الجامعات المشاركة.',
                'provider_name' => 'CEEPUS',
                'funding_type' => 'partial',
                'country_name' => 'Austria',
                'degree_name' => 'Master',
                'total_value' => 6000,
                'application_deadline' => '2026-06-15',
                'application_link' => 'https://www.ceepus.info',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Huygens Scholarship',
                'description' => 'Dutch government scholarship for outstanding students from outside the EU — covers fees + living allowance + travel + visa fees.',
                'description_ar' => 'منحة حكومة هولندا للطلاب المتميزين من خارج الاتحاد الأوروبي — تشمل الرسوم + بدل المعيشة + سفر + رسوم التأشيرة.',
                'provider_name' => 'Nuffic',
                'funding_type' => 'full',
                'country_name' => 'Netherlands',
                'degree_name' => 'Master',
                'total_value' => 50000,
                'application_deadline' => '2026-01-31',
                'application_link' => 'https://www.nuffic.nl',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Belt and Road Scholarship (China)',
                'description' => 'Chinese scholarship for students from Belt and Road countries (including Arab, African, and Central Asian countries) — covers fees + accommodation + monthly stipend.',
                'description_ar' => 'منحة الصين لطلاب دول الحزام والطريق — تشمل الرسوم + الإقامة + مكافأة شهرية.',
                'provider_name' => 'China Scholarship Council (CSC)',
                'funding_type' => 'full',
                'country_name' => 'China',
                'degree_name' => 'PhD',
                'total_value' => 35000,
                'application_deadline' => '2026-05-15',
                'application_link' => 'https://www.csc.edu.cn/chuguo',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
        ];

        $countries = Country::all()->keyBy('name_en');
        $degrees = Degree::all()->keyBy('name');
        
        foreach ($scholarships as $scholarshipData) {
            $country = $countries[$scholarshipData['country_name']] ?? null;
            $degree = $degrees[$scholarshipData['degree_name']] ?? null;
            
            if (!$country || !$degree) {
                echo "Missing country or degree for scholarship: {$scholarshipData['title']}\n";
                continue;
            }

            $scholarship = Scholarship::create([
                'country_id' => $country->id,
                'degree_id' => $degree->id,
                'title' => $scholarshipData['title'],
                'description' => $scholarshipData['description'],
                'description_ar' => $scholarshipData['description_ar'],
                'provider_name' => $scholarshipData['provider_name'],
                'funding_type' => $scholarshipData['funding_type'],
                'total_value' => $scholarshipData['total_value'],
                'application_deadline' => $scholarshipData['application_deadline'],
                'application_link' => $scholarshipData['application_link'],
                'is_verified' => $scholarshipData['is_verified'],
                'is_featured' => $scholarshipData['is_featured'],
                'status' => $scholarshipData['status'],
                'views_count' => 0,
                'saves_count' => 0,
            ]);
            
            echo "✅ Created: {$scholarshipData['title']}\n";
        }
        
        echo "✅ International Scholarships seeded: " . count($scholarships) . "\n";
    }
}
