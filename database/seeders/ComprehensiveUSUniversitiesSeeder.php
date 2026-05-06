<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\Country;
use Illuminate\Support\Str;

class ComprehensiveUSUniversitiesSeeder extends Seeder
{
    public function run(): void
    {
        $universities = [
            // Military Academies
            ['name_en' => 'United States Military Academy (West Point)', 'name_ar' => 'الأكاديمية العسكرية الأمريكية (ويست بوينت)', 'country_name' => 'United States', 'city' => 'West Point', 'state' => 'New York', 'type' => 'Federal', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.westpoint.edu', 'description' => 'Premier military academy producing leaders for the US Army.'],
            ['name_en' => 'United States Naval Academy (Annapolis)', 'name_ar' => 'الأكاديمية البحرية الأمريكية (أنابوليس)', 'country_name' => 'United States', 'city' => 'Annapolis', 'state' => 'Maryland', 'type' => 'Federal', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.usna.edu', 'description' => 'Elite naval academy training officers for the US Navy and Marine Corps.'],
            ['name_en' => 'United States Air Force Academy (USAFA)', 'name_ar' => 'أكاديمية القوات الجوية الأمريكية', 'country_name' => 'United States', 'city' => 'Colorado Springs', 'state' => 'Colorado', 'type' => 'Federal', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.usafa.edu', 'description' => 'Leading institution for aerospace education and military training.'],
            ['name_en' => 'United States Coast Guard Academy', 'name_ar' => 'أكاديمية خفر السواحل الأمريكية', 'country_name' => 'United States', 'city' => 'New London', 'state' => 'Connecticut', 'type' => 'Federal', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.uscga.edu', 'description' => 'Specialized academy training officers for the US Coast Guard.'],
            ['name_en' => 'United States Merchant Marine Academy (USMMA)', 'name_ar' => 'أكاديمية البحرية التجارية الأمريكية', 'country_name' => 'United States', 'city' => 'Kings Point', 'state' => 'New York', 'type' => 'Federal', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.usmma.edu', 'description' => 'Academy focused on maritime industry and merchant marine training.'],
            
            // Military Colleges
            ['name_en' => 'Virginia Military Institute (VMI)', 'name_ar' => 'معهد فرجينيا العسكري', 'country_name' => 'United States', 'city' => 'Lexington', 'state' => 'Virginia', 'type' => 'Public', 'tuition_in_state' => '20490', 'tuition_out_state' => '47434', 'website_url' => 'https://www.vmi.edu', 'description' => 'Oldest state-supported military college in the United States.'],
            ['name_en' => 'Norwich University', 'name_ar' => 'جامعة نورويتش', 'country_name' => 'United States', 'city' => 'Northfield', 'state' => 'Vermont', 'type' => 'Private', 'tuition_in_state' => '47672', 'tuition_out_state' => '47672', 'website_url' => 'https://www.norwich.edu', 'description' => 'Private military university and the birthplace of ROTC.'],
            ['name_en' => 'Citadel Military College', 'name_ar' => 'كلية سيتادل العسكرية', 'country_name' => 'United States', 'city' => 'Charleston', 'state' => 'South Carolina', 'type' => 'Public', 'tuition_in_state' => '14892', 'tuition_out_state' => '39468', 'website_url' => 'https://www.citadel.edu', 'description' => 'Public military college with strong corps of cadets program.'],
            
            // Research Universities
            ['name_en' => 'Yeshiva University', 'name_ar' => 'جامعة يشيفا', 'country_name' => 'United States', 'city' => 'New York', 'state' => 'New York', 'type' => 'Private', 'tuition_in_state' => '45100', 'tuition_out_state' => '45100', 'website_url' => 'https://www.yu.edu', 'description' => 'Major research university combining Jewish studies with liberal arts.'],
            ['name_en' => 'Rockefeller University', 'name_ar' => 'جامعة روكفلر', 'country_name' => 'United States', 'city' => 'New York', 'state' => 'New York', 'type' => 'Private', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.rockefeller.edu', 'description' => 'World-leading biomedical research institution (graduate only).'],
            ['name_en' => 'Clark University', 'name_ar' => 'جامعة كلارك', 'country_name' => 'United States', 'city' => 'Worcester', 'state' => 'Massachusetts', 'type' => 'Private', 'tuition_in_state' => '51750', 'tuition_out_state' => '51750', 'website_url' => 'https://www.clarku.edu', 'description' => 'Research university with strong focus on psychology and geography.'],
            ['name_en' => 'Brandeis University', 'name_ar' => 'جامعة برانديز', 'country_name' => 'United States', 'city' => 'Waltham', 'state' => 'Massachusetts', 'type' => 'Private', 'tuition_in_state' => '62372', 'tuition_out_state' => '62372', 'website_url' => 'https://www.brandeis.edu', 'description' => 'Private research university with Jewish roots and global focus.'],
            ['name_en' => 'Babson College', 'name_ar' => 'كلية بابسون', 'country_name' => 'United States', 'city' => 'Wellesley', 'state' => 'Massachusetts', 'type' => 'Private', 'tuition_in_state' => '57592', 'tuition_out_state' => '57592', 'website_url' => 'https://www.babson.edu', 'description' => '#1 ranked college for entrepreneurship studies.'],
            ['name_en' => 'Bentley University', 'name_ar' => 'جامعة بنتلي', 'country_name' => 'United States', 'city' => 'Waltham', 'state' => 'Massachusetts', 'type' => 'Private', 'tuition_in_state' => '52950', 'tuition_out_state' => '52950', 'website_url' => 'https://www.bentley.edu', 'description' => 'Business-focused university with strong accounting and finance programs.'],
            ['name_en' => 'Olin College of Engineering', 'name_ar' => 'كلية أولين للهندسة', 'country_name' => 'United States', 'city' => 'Needham', 'state' => 'Massachusetts', 'type' => 'Private', 'tuition_in_state' => '57590', 'tuition_out_state' => '57590', 'website_url' => 'https://www.olin.edu', 'description' => 'Innovative engineering college with project-based curriculum.'],
            
            // Liberal Arts Colleges
            ['name_en' => 'Barnard College (Columbia)', 'name_ar' => 'كلية بارنارد (كولومبيا)', 'country_name' => 'United States', 'city' => 'New York', 'state' => 'New York', 'type' => 'Private', 'tuition_in_state' => '64026', 'tuition_out_state' => '64026', 'website_url' => 'https://barnard.edu', 'description' => "Women's liberal arts college affiliated with Columbia University."],
            ['name_en' => 'Wesleyan University', 'name_ar' => 'جامعة ويسليان', 'country_name' => 'United States', 'city' => 'Middletown', 'state' => 'Connecticut', 'type' => 'Private', 'tuition_in_state' => '64524', 'tuition_out_state' => '64524', 'website_url' => 'https://www.wesleyan.edu', 'description' => 'Progressive liberal arts college known for creative writing and film.'],
            ['name_en' => 'Reed College', 'name_ar' => 'كلية ريد', 'country_name' => 'United States', 'city' => 'Portland', 'state' => 'Oregon', 'type' => 'Private', 'tuition_in_state' => '63180', 'tuition_out_state' => '63180', 'website_url' => 'https://www.reed.edu', 'description' => 'Intellectual liberal arts college with rigorous academics.'],
            ['name_en' => 'Skidmore College', 'name_ar' => 'كلية سكيدمور', 'country_name' => 'United States', 'city' => 'Saratoga Springs', 'state' => 'New York', 'type' => 'Private', 'tuition_in_state' => '60876', 'tuition_out_state' => '60876', 'website_url' => 'https://www.skidmore.edu', 'description' => 'Liberal arts college known for arts and business programs.'],
            ['name_en' => 'Union College', 'name_ar' => 'كلية يونيون', 'country_name' => 'United States', 'city' => 'Schenectady', 'state' => 'New York', 'type' => 'Private', 'tuition_in_state' => '62985', 'tuition_out_state' => '62985', 'website_url' => 'https://www.union.edu', 'description' => 'Liberal arts college with strong engineering and humanities.'],
            ['name_en' => 'Bates College', 'name_ar' => 'كلية بيتس', 'country_name' => 'United States', 'city' => 'Lewiston', 'state' => 'Maine', 'type' => 'Private', 'tuition_in_state' => '62560', 'tuition_out_state' => '62560', 'website_url' => 'https://www.bates.edu', 'description' => 'Progressive liberal arts college with test-optional admissions.'],
            ['name_en' => 'Colorado College', 'name_ar' => 'كلية كولورادو', 'country_name' => 'United States', 'city' => 'Colorado Springs', 'state' => 'Colorado', 'type' => 'Private', 'tuition_in_state' => '62376', 'tuition_out_state' => '62376', 'website_url' => 'https://www.coloradocollege.edu', 'description' => 'Liberal arts college with unique block plan curriculum.'],
            ['name_en' => 'Davidson College', 'name_ar' => 'كلية دافيدسون', 'country_name' => 'United States', 'city' => 'Davidson', 'state' => 'North Carolina', 'type' => 'Private', 'tuition_in_state' => '58992', 'tuition_out_state' => '58992', 'website_url' => 'https://www.davidson.edu', 'description' => 'Highly selective liberal arts college with honor code.'],
            
            // Public Universities
            ['name_en' => 'University of California, Merced', 'name_ar' => 'جامعة كاليفورنيا، ميرسيد', 'country_name' => 'United States', 'city' => 'Merced', 'state' => 'California', 'type' => 'Public', 'tuition_in_state' => '14312', 'tuition_out_state' => '44066', 'website_url' => 'https://www.ucmerced.edu', 'description' => 'Newest UC campus with focus on sustainability and research.'],
            ['name_en' => 'California State University, Long Beach', 'name_ar' => 'جامعة كاليفورنيا الحكومية، لونغ بيتش', 'country_name' => 'United States', 'city' => 'Long Beach', 'state' => 'California', 'type' => 'Public', 'tuition_in_state' => '6600', 'tuition_out_state' => '18720', 'website_url' => 'https://www.csulb.edu', 'description' => 'Large public university with diverse programs and strong community ties.'],
            ['name_en' => 'San Diego State University (SDSU)', 'name_ar' => 'جامعة سان دييغو الحكومية', 'country_name' => 'United States', 'city' => 'San Diego', 'state' => 'California', 'type' => 'Public', 'tuition_in_state' => '7930', 'tuition_out_state' => '20050', 'website_url' => 'https://www.sdsu.edu', 'description' => 'Major public research university in Southern California.'],
            ['name_en' => 'Cal Poly San Luis Obispo', 'name_ar' => 'كال بولي سان لويس أوبيسبو', 'country_name' => 'United States', 'city' => 'San Luis Obispo', 'state' => 'California', 'type' => 'Public', 'tuition_in_state' => '9432', 'tuition_out_state' => '21552', 'website_url' => 'https://www.calpoly.edu', 'description' => 'Top-ranked polytechnic university with "Learn by Doing" approach.'],
            ['name_en' => 'University of Cincinnati', 'name_ar' => 'جامعة سينسيناتي', 'country_name' => 'United States', 'city' => 'Cincinnati', 'state' => 'Ohio', 'type' => 'Public', 'tuition_in_state' => '12548', 'tuition_out_state' => '28644', 'website_url' => 'https://www.uc.edu', 'description' => 'Major research university with renowned co-op program.'],
            ['name_en' => 'University of Georgia', 'name_ar' => 'جامعة جورجيا', 'country_name' => 'United States', 'city' => 'Athens', 'state' => 'Georgia', 'type' => 'Public', 'tuition_in_state' => '11180', 'tuition_out_state' => '30220', 'website_url' => 'https://www.uga.edu', 'description' => 'First state-chartered university in the United States.'],
            ['name_en' => 'University of Memphis', 'name_ar' => 'جامعة ممفيس', 'country_name' => 'United States', 'city' => 'Memphis', 'state' => 'Tennessee', 'type' => 'Public', 'tuition_in_state' => '10400', 'tuition_out_state' => '19800', 'website_url' => 'https://www.memphis.edu', 'description' => 'Major research university with strong music and business programs.'],
            
            // CUNY System
            ['name_en' => 'CUNY City College of New York (CCNY)', 'name_ar' => 'كلية مدينة نيويورك (CUNY)', 'country_name' => 'United States', 'city' => 'New York', 'state' => 'New York', 'type' => 'Public', 'tuition_in_state' => '7340', 'tuition_out_state' => '15320', 'website_url' => 'https://www.ccny.cuny.edu', 'description' => 'First public institution of higher education in the US.'],
            ['name_en' => 'Hunter College (CUNY)', 'name_ar' => 'كلية هنتر (CUNY)', 'country_name' => 'United States', 'city' => 'New York', 'state' => 'New York', 'type' => 'Public', 'tuition_in_state' => '7340', 'tuition_out_state' => '15320', 'website_url' => 'https://www.hunter.cuny.edu', 'description' => 'Largest CUNY college with strong liberal arts and sciences.'],
            ['name_en' => 'Brooklyn College (CUNY)', 'name_ar' => 'كلية بروكلين (CUNY)', 'country_name' => 'United States', 'city' => 'Brooklyn', 'state' => 'New York', 'type' => 'Public', 'tuition_in_state' => '7340', 'tuition_out_state' => '15320', 'website_url' => 'https://www.brooklyn.cuny.edu', 'description' => 'Beautiful campus known for strong academics and diversity.'],
            ['name_en' => 'Queens College (CUNY)', 'name_ar' => 'كلية كوينز (CUNY)', 'country_name' => 'United States', 'city' => 'Flushing', 'state' => 'New York', 'type' => 'Public', 'tuition_in_state' => '7340', 'tuition_out_state' => '15320', 'website_url' => 'https://www.qc.cuny.edu', 'description' => 'Liberal arts college with strong education and business programs.'],
            
            // Religious Universities
            ['name_en' => 'Liberty University', 'name_ar' => 'جامعة ليبرتي', 'country_name' => 'United States', 'city' => 'Lynchburg', 'state' => 'Virginia', 'type' => 'Private', 'tuition_in_state' => '22700', 'tuition_out_state' => '22700', 'website_url' => 'https://www.liberty.edu', 'description' => 'Largest Christian university in the world with online focus.'],
            ['name_en' => 'Pepperdine University (Malibu)', 'name_ar' => 'جامعة بيبردين (ماليبو)', 'country_name' => 'United States', 'city' => 'Malibu', 'state' => 'California', 'type' => 'Private', 'tuition_in_state' => '62652', 'tuition_out_state' => '62652', 'website_url' => 'https://www.pepperdine.edu', 'description' => 'Scenic Christian university overlooking the Pacific Ocean.'],
            ['name_en' => 'Biola University', 'name_ar' => 'جامعة بيولا', 'country_name' => 'United States', 'city' => 'La Mirada', 'state' => 'California', 'type' => 'Private', 'tuition_in_state' => '45450', 'tuition_out_state' => '45450', 'website_url' => 'https://www.biola.edu', 'description' => 'Conservative Christian university with strong theology programs.'],
            ['name_en' => 'Wheaton College (Illinois)', 'name_ar' => 'كلية ويتون (إلينوي)', 'country_name' => 'United States', 'city' => 'Wheaton', 'state' => 'Illinois', 'type' => 'Private', 'tuition_in_state' => '42820', 'tuition_out_state' => '42820', 'website_url' => 'https://www.wheaton.edu', 'description' => 'Top-ranked evangelical Christian liberal arts college.'],
            
            // State Universities in Various States
            ['name_en' => 'Oklahoma State University', 'name_ar' => 'جامعة أوكلاهوما الحكومية', 'country_name' => 'United States', 'city' => 'Stillwater', 'state' => 'Oklahoma', 'type' => 'Public', 'tuition_in_state' => '9178', 'tuition_out_state' => '24058', 'website_url' => 'https://go.okstate.edu', 'description' => 'Land-grant university with strong agriculture and engineering programs.'],
            ['name_en' => 'University of Oklahoma', 'name_ar' => 'جامعة أوكلاهوما', 'country_name' => 'United States', 'city' => 'Norman', 'state' => 'Oklahoma', 'type' => 'Public', 'tuition_in_state' => '11500', 'tuition_out_state' => '27140', 'website_url' => 'https://www.ou.edu', 'description' => 'Major research university with prominent football program.'],
            ['name_en' => 'University of New Mexico (UNM)', 'name_ar' => 'جامعة نيو مكسيكو', 'country_name' => 'United States', 'city' => 'Albuquerque', 'state' => 'New Mexico', 'type' => 'Public', 'tuition_in_state' => '8497', 'tuition_out_state' => '24635', 'website_url' => 'https://www.unm.edu', 'description' => 'Flagship university with strong Native American and Hispanic programs.'],
            ['name_en' => 'University of Wyoming (UW)', 'name_ar' => 'جامعة وايومنغ', 'country_name' => 'United States', 'city' => 'Laramie', 'state' => 'Wyoming', 'type' => 'Public', 'tuition_in_state' => '5700', 'tuition_out_state' => '20500', 'website_url' => 'https://www.uwyo.edu', 'description' => 'Only four-year university in Wyoming with strong energy programs.'],
            ['name_en' => 'Portland State University (PSU)', 'name_ar' => 'جامعة بورتلاند الحكومية', 'country_name' => 'United States', 'city' => 'Portland', 'state' => 'Oregon', 'type' => 'Public', 'tuition_in_state' => '8688', 'tuition_out_state' => '27360', 'website_url' => 'https://www.pdx.edu', 'description' => 'Urban research university with sustainability focus.'],
            ['name_en' => 'Washington State University (WSU)', 'name_ar' => 'جامعة ولاية واشنطن', 'country_name' => 'United States', 'city' => 'Pullman', 'state' => 'Washington', 'type' => 'Public', 'tuition_in_state' => '11056', 'tuition_out_state' => '25616', 'website_url' => 'https://www.wsu.edu', 'description' => 'Land-grant university with strong agriculture and veterinary programs.'],
            
            // Specialized Institutions
            ['name_en' => 'Massachusetts College of Pharmacy and Health Sciences (MCPHS)', 'name_ar' => 'كلية ماساتشوستس للصيدلة والعلوم الصحية', 'country_name' => 'United States', 'city' => 'Boston', 'state' => 'Massachusetts', 'type' => 'Private', 'tuition_in_state' => '38720', 'tuition_out_state' => '38720', 'website_url' => 'https://www.mcphs.edu', 'description' => 'Specialized health sciences university with top pharmacy programs.'],
            ['name_en' => 'Thomas Jefferson School of Law', 'name_ar' => 'كلية توماس جيفرسون للقانون', 'country_name' => 'United States', 'city' => 'San Diego', 'state' => 'California', 'type' => 'Private', 'tuition_in_state' => '52900', 'tuition_out_state' => '52900', 'website_url' => 'https://www.tjsl.edu', 'description' => 'Law school with focus on practical skills and innovation.'],
            ['name_en' => 'New England Law | Boston', 'name_ar' => 'كلية نيو إنجلاند للقانون | بوسطن', 'country_name' => 'United States', 'city' => 'Boston', 'state' => 'Massachusetts', 'type' => 'Private', 'tuition_in_state' => '54250', 'tuition_out_state' => '54250', 'website_url' => 'https://www.nesl.edu', 'description' => 'Law school with strong public interest and international programs.'],
        ];

        $country = Country::where('name_en', 'United States')->first();
        if (!$country) {
            echo "Country 'United States' not found!\n";
            return;
        }

        foreach ($universities as $universityData) {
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
        
        echo "✅ Comprehensive US Universities seeded: " . count($universities) . "\n";
    }
}
