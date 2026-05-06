<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\Country;
use Illuminate\Support\Str;

class ComprehensiveEuropeanUniversitiesSeeder extends Seeder
{
    public function run(): void
    {
        $universities = [
            // United Kingdom Additional Universities
            ['name_en' => 'University of Dundee', 'name_ar' => 'جامعة دندي', 'country_name' => 'United Kingdom', 'city' => 'Dundee', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '21000', 'website_url' => 'https://www.dundee.ac.uk', 'description' => 'Leading Scottish university with strong life sciences and medicine programs.'],
            ['name_en' => 'University of Strathclyde', 'name_ar' => 'جامعة ستراثكلايد', 'country_name' => 'United Kingdom', 'city' => 'Glasgow', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '24000', 'website_url' => 'https://www.strath.ac.uk', 'description' => 'Technological university with excellent engineering and business schools.'],
            ['name_en' => 'University of Surrey', 'name_ar' => 'جامعة سري', 'country_name' => 'United Kingdom', 'city' => 'Guildford', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '24000', 'website_url' => 'https://www.surrey.ac.uk', 'description' => 'Research-intensive university with top-ranked hospitality programs.'],
            ['name_en' => 'Brunel University London', 'name_ar' => 'جامعة برونيل لندن', 'country_name' => 'United Kingdom', 'city' => 'Uxbridge', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '25000', 'website_url' => 'https://www.brunel.ac.uk', 'description' => 'Technical university named after Isambard Kingdom Brunel.'],
            ['name_en' => 'City, University of London', 'name_ar' => 'سيتي، جامعة لندن', 'country_name' => 'United Kingdom', 'city' => 'London', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '25000', 'website_url' => 'https://www.city.ac.uk', 'description' => 'Specialized university with business, law, and health sciences focus.'],
            ['name_en' => 'Goldsmiths, University of London', 'name_ar' => 'غولدسميث، جامعة لندن', 'country_name' => 'United Kingdom', 'city' => 'London', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '22000', 'website_url' => 'https://www.gold.ac.uk', 'description' => 'Creative arts university known for media, communications, and music.'],
            ['name_en' => 'Royal Holloway, University of London', 'name_ar' => 'رويال هولواي، جامعة لندن', 'country_name' => 'United Kingdom', 'city' => 'Egham', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '24000', 'website_url' => 'https://www.royalholloway.ac.uk', 'description' => 'Beautiful campus university with strong arts and sciences.'],
            ['name_en' => 'University of Kent', 'name_ar' => 'جامعة كنت', 'country_name' => 'United Kingdom', 'city' => 'Canterbury', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '22500', 'website_url' => 'https://www.kent.ac.uk', 'description' => 'UK\'s European university with strong European studies programs.'],
            ['name_en' => 'University of Essex', 'name_ar' => 'جامعة إسكس', 'country_name' => 'United Kingdom', 'city' => 'Colchester', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '22000', 'website_url' => 'https://www.essex.ac.uk', 'description' => 'Research university with social sciences and humanities excellence.'],
            ['name_en' => 'University of East Anglia (UEA)', 'name_ar' => 'جامعة إيست أنجليا', 'country_name' => 'United Kingdom', 'city' => 'Norwich', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '24000', 'website_url' => 'https://www.uea.ac.uk', 'description' => 'Leading university for creative writing and environmental sciences.'],
            ['name_en' => 'University of Leicester', 'name_ar' => 'جامعة ليستر', 'country_name' => 'United Kingdom', 'city' => 'Leicester', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '23000', 'website_url' => 'https://le.ac.uk', 'description' => 'Research university with space research and genetics excellence.'],
            ['name_en' => 'Aston University', 'name_ar' => 'جامعة أستون', 'country_name' => 'United Kingdom', 'city' => 'Birmingham', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '23500', 'website_url' => 'https://www.aston.ac.uk', 'description' => 'Business and engineering university with strong industry links.'],
            ['name_en' => 'University of Plymouth', 'name_ar' => 'جامعة بليموث', 'country_name' => 'United Kingdom', 'city' => 'Plymouth', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '22000', 'website_url' => 'https://www.plymouth.ac.uk', 'description' => 'Marine sciences and medicine university in southwest England.'],
            ['name_en' => 'Swansea University', 'name_ar' => 'جامعة سوانزي', 'country_name' => 'United Kingdom', 'city' => 'Swansea', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '22000', 'website_url' => 'https://www.swansea.ac.uk', 'description' => 'Welsh university with engineering and medical research excellence.'],
            ['name_en' => 'Northumbria University', 'name_ar' => 'جامعة نورثمبريا', 'country_name' => 'United Kingdom', 'city' => 'Newcastle', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '22000', 'website_url' => 'https://www.northumbria.ac.uk', 'description' => 'Modern university with design and business programs.'],
            ['name_en' => 'Coventry University', 'name_ar' => 'جامعة كوفنتري', 'country_name' => 'United Kingdom', 'city' => 'Coventry', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '21000', 'website_url' => 'https://www.coventry.ac.uk', 'description' => 'Modern university with automotive and design programs.'],
            ['name_en' => 'Bournemouth University', 'name_ar' => 'جامعة بورنموث', 'country_name' => 'United Kingdom', 'city' => 'Bournemouth', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '21000', 'website_url' => 'https://www.bournemouth.ac.uk', 'description' => 'Media and tourism university on England\'s south coast.'],
            
            // Kazakhstan
            ['name_en' => 'Nazarbayev University (NU)', 'name_ar' => 'جامعة نزارباييف', 'country_name' => 'Kazakhstan', 'city' => 'Astana', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '15000', 'website_url' => 'https://nu.edu.kz', 'description' => 'Premier research university in Central Asia with international partnerships.'],
            ['name_en' => 'Al-Farabi Kazakh National University (KazNU)', 'name_ar' => 'الجامعة الوطنية الكازاخية أل فارابي', 'country_name' => 'Kazakhstan', 'city' => 'Almaty', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '4000', 'website_url' => 'https://www.kaznu.kz', 'description' => 'Oldest and largest university in Kazakhstan.'],
            
            // Azerbaijan
            ['name_en' => 'Azerbaijan State Oil and Industry University (ASOIU)', 'name_ar' => 'جامعة أذربيجان الحكومية للنفط والصناعة', 'country_name' => 'Azerbaijan', 'city' => 'Baku', 'type' => 'Public', 'tuition_in_state' => '2000', 'tuition_out_state' => '5000', 'website_url' => 'https://asoiu.edu.az', 'description' => 'Leading technical university focused on oil and gas industry.'],
            ['name_en' => 'Baku State University', 'name_ar' => 'جامعة باكو الحكومية', 'country_name' => 'Azerbaijan', 'city' => 'Baku', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '4000', 'website_url' => 'https://bsu.edu.az', 'description' => 'Premier comprehensive university in Azerbaijan.'],
            
            // Serbia
            ['name_en' => 'University of Belgrade', 'name_ar' => 'جامعة بلغراد', 'country_name' => 'Serbia', 'city' => 'Belgrade', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '8000', 'website_url' => 'https://www.bg.ac.rs', 'description' => 'Largest and most prestigious university in the Balkans.'],
            ['name_en' => 'University of Novi Sad', 'name_ar' => 'جامعة نوفي ساد', 'country_name' => 'Serbia', 'city' => 'Novi Sad', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '6000', 'website_url' => 'https://www.uns.ac.rs', 'description' => 'Modern university with strong technical and arts programs.'],
            
            // Slovakia
            ['name_en' => 'Comenius University Bratislava', 'name_ar' => 'جامعة كومينيوس براتيسلافا', 'country_name' => 'Slovakia', 'city' => 'Bratislava', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '10000', 'website_url' => 'https://www.uniba.sk', 'description' => 'Largest university in Slovakia with comprehensive programs.'],
            ['name_en' => 'Slovak University of Technology (STU)', 'name_ar' => 'الجامعة السلوفاكية للتكنولوجيا', 'country_name' => 'Slovakia', 'city' => 'Bratislava', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '7000', 'website_url' => 'https://www.stuba.sk', 'description' => 'Leading technical university in Slovakia.'],
            
            // Slovenia
            ['name_en' => 'University of Ljubljana (UL)', 'name_ar' => 'جامعة ليوبليانا', 'country_name' => 'Slovenia', 'city' => 'Ljubljana', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '5000', 'website_url' => 'https://www.uni-lj.si', 'description' => 'Largest and oldest university in Slovenia.'],
            ['name_en' => 'University of Maribor (UM)', 'name_ar' => 'جامعة ماريبور', 'country_name' => 'Slovenia', 'city' => 'Maribor', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '5000', 'website_url' => 'https://www.um.si', 'description' => 'Second largest university in Slovenia.'],
            
            // Spain Additional Universities
            ['name_en' => 'University of Barcelona (UB)', 'name_ar' => 'جامعة برشلونة', 'country_name' => 'Spain', 'city' => 'Barcelona', 'type' => 'Public', 'tuition_in_state' => '2000', 'tuition_out_state' => '8000', 'website_url' => 'https://www.ub.edu', 'description' => 'Leading university in Catalonia with comprehensive programs.'],
            ['name_en' => 'Complutense University of Madrid (UCM)', 'name_ar' => 'جامعة كمبلوتنسة مدريد', 'country_name' => 'Spain', 'city' => 'Madrid', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '7000', 'website_url' => 'https://www.ucm.es', 'description' => 'Largest and most prestigious university in Spain.'],
            ['name_en' => 'Polytechnic University of Madrid (UPM)', 'name_ar' => 'الجامعة المتعددة التقنيات مدريد', 'country_name' => 'Spain', 'city' => 'Madrid', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '8000', 'website_url' => 'https://www.upm.es', 'description' => 'Top technical university in Spain.'],
            ['name_en' => 'IE University', 'name_ar' => 'جامعة IE', 'country_name' => 'Spain', 'city' => 'Madrid/Segovia', 'type' => 'Private', 'tuition_in_state' => '28000', 'tuition_out_state' => '45000', 'website_url' => 'https://www.ie.edu', 'description' => 'Top-ranked private business and law university.'],
            ['name_en' => 'ESADE Business School', 'name_ar' => 'كلية إساد للأعمال', 'country_name' => 'Spain', 'city' => 'Barcelona', 'type' => 'Private', 'tuition_in_state' => '35000', 'tuition_out_state' => '50000', 'website_url' => 'https://www.esade.edu', 'description' => 'Premier business school in Spain.'],
            ['name_en' => 'University of Navarra (UNAV)', 'name_ar' => 'جامعة نابارا', 'country_name' => 'Spain', 'city' => 'Pamplona', 'type' => 'Private', 'tuition_in_state' => '12000', 'tuition_out_state' => '19000', 'website_url' => 'https://www.unav.edu', 'description' => 'Top private university with strong business and medicine programs.'],
            ['name_en' => 'University of Granada (UGR)', 'name_ar' => 'جامعة غرناطة', 'country_name' => 'Spain', 'city' => 'Granada', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '6000', 'website_url' => 'https://www.ugr.es', 'description' => 'Historic university with strong Arabic studies programs.'],
            ['name_en' => 'University of the Basque Country (UPV/EHU)', 'name_ar' => 'جامعة الباسك', 'country_name' => 'Spain', 'city' => 'Bilbao', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '7000', 'website_url' => 'https://www.ehu.eus', 'description' => 'Leading university in Basque region with bilingual education.'],
            
            // Sweden Additional Universities
            ['name_en' => 'Karolinska Institute (KI)', 'name_ar' => 'معهد كارولينسكا', 'country_name' => 'Sweden', 'city' => 'Stockholm', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '22000', 'website_url' => 'https://ki.se', 'description' => 'World-leading medical university (Nobel Prize assembly).'],
            ['name_en' => 'KTH Royal Institute of Technology', 'name_ar' => 'معهد كالت الملكي للتكنولوجيا', 'country_name' => 'Sweden', 'city' => 'Stockholm', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '18000', 'website_url' => 'https://www.kth.se', 'description' => 'Sweden\'s largest technical university.'],
            ['name_en' => 'Uppsala University', 'name_ar' => 'جامعة أوبسالا', 'country_name' => 'Sweden', 'city' => 'Uppsala', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '18000', 'website_url' => 'https://www.uu.se', 'description' => 'Nordic region\'s oldest university.'],
            ['name_en' => 'Lund University', 'name_ar' => 'جامعة لوند', 'country_name' => 'Sweden', 'city' => 'Lund', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '16000', 'website_url' => 'https://www.lu.se', 'description' => 'Top-ranked Scandinavian university.'],
            ['name_en' => 'Chalmers University of Technology', 'name_ar' => 'جامعة شالمر للتكنولوجيا', 'country_name' => 'Sweden', 'city' => 'Gothenburg', 'type' => 'Private', 'tuition_in_state' => '0', 'tuition_out_state' => '18000', 'website_url' => 'https://www.chalmers.se', 'description' => 'Private technical university with engineering excellence.'],
            ['name_en' => 'Stockholm University', 'name_ar' => 'جامعة ستوكهولم', 'country_name' => 'Sweden', 'city' => 'Stockholm', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '14000', 'website_url' => 'https://www.su.se', 'description' => 'Large public university in Swedish capital.'],
            ['name_en' => 'Stockholm School of Economics (SSE)', 'name_ar' => 'كلية ستوكهولم للاقتصاد', 'country_name' => 'Sweden', 'city' => 'Stockholm', 'type' => 'Private', 'tuition_in_state' => '7000', 'tuition_out_state' => '15000', 'website_url' => 'https://www.hhs.se', 'description' => 'Top business school in Northern Europe.'],
            
            // Switzerland Additional Universities
            ['name_en' => 'University of Zurich (UZH)', 'name_ar' => 'جامعة زيورخ', 'country_name' => 'Switzerland', 'city' => 'Zurich', 'type' => 'Public', 'tuition_in_state' => '720', 'tuition_out_state' => '720', 'website_url' => 'https://www.uzh.ch', 'description' => 'Switzerland\'s largest university with comprehensive programs.'],
            ['name_en' => 'University of Geneva (UNIGE)', 'name_ar' => 'جامعة جنيف', 'country_name' => 'Switzerland', 'city' => 'Geneva', 'type' => 'Public', 'tuition_in_state' => '500', 'tuition_out_state' => '500', 'website_url' => 'https://www.unige.ch', 'description' => 'International university in diplomatic center of Europe.'],
            ['name_en' => 'University of St. Gallen (HSG)', 'name_ar' => 'جامعة سانت غالن', 'country_name' => 'Switzerland', 'city' => 'St. Gallen', 'type' => 'Public', 'tuition_in_state' => '721', 'tuition_out_state' => '721', 'website_url' => 'https://www.unisg.ch', 'description' => 'Top-ranked business school in continental Europe.'],
            ['name_en' => 'University of Basel', 'name_ar' => 'جامعة بازل', 'country_name' => 'Switzerland', 'city' => 'Basel', 'type' => 'Public', 'tuition_in_state' => '850', 'tuition_out_state' => '850', 'website_url' => 'https://www.unibas.ch', 'description' => 'Switzerland\'s oldest university with life sciences excellence.'],
            ['name_en' => 'University of Bern', 'name_ar' => 'جامعة برن', 'country_name' => 'Switzerland', 'city' => 'Bern', 'type' => 'Public', 'tuition_in_state' => '745', 'tuition_out_state' => '745', 'website_url' => 'https://www.unibe.ch', 'description' => 'Capital city university with strong medical programs.'],
            ['name_en' => 'University of Lausanne (UNIL)', 'name_ar' => 'جامعة لوزان', 'country_name' => 'Switzerland', 'city' => 'Lausanne', 'type' => 'Public', 'tuition_in_state' => '580', 'tuition_out_state' => '580', 'website_url' => 'https://www.unil.ch', 'description' => 'French-speaking university with business and sciences.'],
            
            // Ukraine
            ['name_en' => 'Taras Shevchenko National University of Kyiv', 'name_ar' => 'الجامعة الوطنية تاراس شفتشينكو كييف', 'country_name' => 'Ukraine', 'city' => 'Kyiv', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '4000', 'website_url' => 'https://www.univ.kiev.ua', 'description' => 'Premier university in Ukraine with comprehensive programs.'],
            ['name_en' => 'Igor Sikorsky Kyiv Polytechnic Institute (KPI)', 'name_ar' => 'معهد كييف البوليتكنيكي إيغور سيكورسكي', 'country_name' => 'Ukraine', 'city' => 'Kyiv', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '3500', 'website_url' => 'https://kpi.ua', 'description' => 'Leading technical university in Ukraine.'],
            ['name_en' => 'Kharkiv National University (KhNU)', 'name_ar' => 'الجامعة الوطنية خاركيف', 'country_name' => 'Ukraine', 'city' => 'Kharkiv', 'type' => 'Public', 'tuition_in_state' => '1200', 'tuition_out_state' => '3500', 'website_url' => 'https://www.univer.kharkov.ua', 'description' => 'Major research university in eastern Ukraine.'],
            
            // Vatican City
            ['name_en' => 'Pontifical Gregorian University', 'name_ar' => 'الجامعة البابوية غريغورية', 'country_name' => 'Vatican City', 'city' => 'Vatican City/Rome', 'type' => 'Private (Pontifical)', 'tuition_in_state' => '2000', 'tuition_out_state' => '5000', 'website_url' => 'https://www.unigre.it', 'description' => 'Premier Jesuit university for theology and philosophy.'],
            ['name_en' => 'Pontifical Lateran University', 'name_ar' => 'الجامعة البابوية اللاترانية', 'country_name' => 'Vatican City', 'city' => 'Vatican City/Rome', 'type' => 'Private (Pontifical)', 'tuition_in_state' => '2000', 'tuition_out_state' => '5000', 'website_url' => 'https://www.pul.it', 'description' => 'Pontifical university for canon law and theology.'],
        ];

        $countries = Country::all()->keyBy('name_en');
        
        foreach ($universities as $universityData) {
            $country = $countries[$universityData['country_name']] ?? null;
            if (!$country) {
                echo "Country '{$universityData['country_name']}' not found!\n";
                continue;
            }

            $university = University::create([
                'country_id' => $country->id,
                'name_en' => $universityData['name_en'],
                'name_ar' => $universityData['name_ar'],
                'slug' => Str::slug($universityData['name_en']),
                'city' => $universityData['city'],
                'type' => $universityData['type'],
                'tuition_in_state' => $universityData['tuition_in_state'],
                'tuition_out_state' => $universityData['tuition_out_state'],
                'website_url' => $universityData['website_url'],
                'email' => 'info@' . Str::slug($universityData['name_en']) . '.edu',
                'description' => $universityData['description'],
                'description_ar' => $universityData['description'],
                'is_active' => true,
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published',
                'views_count' => 0,
                'saves_count' => 0,
            ]);
            
            echo "✅ Created: {$universityData['name_en']}\n";
        }
        
        echo "✅ Comprehensive European Universities seeded: " . count($universities) . "\n";
    }
}
