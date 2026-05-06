<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\Country;
use Illuminate\Support\Str;

class TopUSUniversitiesSeeder extends Seeder
{
    public function run(): void
    {
        echo "Seeding Top US Universities...\n";
        
        $country = Country::where('name_en', 'United States')->first();
        if (!$country) {
            echo "United States country not found!\n";
            return;
        }
        
        $universities = [
            // 1. Harvard University
            [
                'name_en' => 'Harvard University',
                'name_ar' => 'جامعة هارفارد',
                'slug' => 'harvard-university',
                'city' => 'Cambridge',
                'state' => 'MA',
                'type' => 'Private',
                'tuition_in_state' => 59000,
                'tuition_out_state' => 59000,
                'website_url' => 'https://harvard.edu',
                'description' => 'Ivy League university with world-class programs in Law, Medicine, Business, Computer Science, Engineering, Education, Public Health, Government, and Arts & Sciences.',
                'description_ar' => 'جامعة من رابطة آيفي ليغ مع برامج عالمية المستوى في القانون، الطب، الأعمال، علوم الكمبيوتر، الهندسة، التربية، الصحة العامة، الحكومة، والآداب والعلوم.',
                'colleges' => 'Law, Medicine, Business (MBA), Computer Science, Engineering, Education, Public Health, Government, Arts & Sciences',
                'scholarships' => 'Harvard Need-Based Aid (100% of need met), Fulbright Program, Harvard Merit Awards'
            ],
            
            // 2. MIT
            [
                'name_en' => 'Massachusetts Institute of Technology (MIT)',
                'name_ar' => 'معهد ماساتشوستس للتكنولوجيا',
                'slug' => 'massachusetts-institute-of-technology-mit',
                'city' => 'Cambridge',
                'state' => 'MA',
                'type' => 'Private',
                'tuition_in_state' => 60000,
                'tuition_out_state' => 60000,
                'website_url' => 'https://mit.edu',
                'description' => 'World-renowned technical institute with top programs in Engineering, Computer Science, Physics, Mathematics, Biology, Economics, Architecture, and Management.',
                'description_ar' => 'معهد تقني مشهور عالميًا مع برامج ممتازة في الهندسة، علوم الكمبيوتر، الفيزياء، الرياضيات، الأحياء، الاقتصاد، الهندسة المعمارية، والإدارة.',
                'colleges' => 'Engineering, Computer Science, Physics, Mathematics, Biology, Economics, Architecture, Management (Sloan)',
                'scholarships' => 'MIT Need-Based Aid (100% need met), Knight Science Journalism Fellowship, Fulbright'
            ],
            
            // 3. Stanford University
            [
                'name_en' => 'Stanford University',
                'name_ar' => 'جامعة ستانفورد',
                'slug' => 'stanford-university',
                'city' => 'Stanford',
                'state' => 'CA',
                'type' => 'Private',
                'tuition_in_state' => 62000,
                'tuition_out_state' => 62000,
                'website_url' => 'https://stanford.edu',
                'description' => 'Prestigious research university with excellence in Engineering, Computer Science, Medicine, Law, Business, Education, Earth Sciences, and Humanities.',
                'description_ar' => 'جامعة بحثية مرموقة مع تميز في الهندسة، علوم الكمبيوتر، الطب، القانون، الأعمال، التربية، علوم الأرض، والعلوم الإنسانية.',
                'colleges' => 'Engineering, Computer Science, Medicine, Law, Business (GSB), Education, Earth Sciences, Humanities',
                'scholarships' => 'Knight-Hennessy Scholars (fully funded), Stanford Need-Based Aid, Fulbright'
            ],
            
            // 4. Yale University
            [
                'name_en' => 'Yale University',
                'name_ar' => 'جامعة ييل',
                'slug' => 'yale-university',
                'city' => 'New Haven',
                'state' => 'CT',
                'type' => 'Private',
                'tuition_in_state' => 64000,
                'tuition_out_state' => 64000,
                'website_url' => 'https://yale.edu',
                'description' => 'Ivy League institution with distinguished programs in Law, Medicine, Arts & Sciences, Engineering, Management, Music, Architecture, and Public Health.',
                'description_ar' => 'مؤسسة من رابطة آيفي ليغ مع برامج مميزة في القانون، الطب، الآداب والعلوم، الهندسة، الإدارة، الموسيقى، الهندسة المعمارية، والصحة العامة.',
                'colleges' => 'Law, Medicine, Arts & Sciences, Engineering, Management, Music, Architecture, Public Health',
                'scholarships' => 'Yale Need-Based Aid (average $50,000+), Yale World Fellows, Fulbright'
            ],
            
            // 5. Princeton University
            [
                'name_en' => 'Princeton University',
                'name_ar' => 'جامعة برنستون',
                'slug' => 'princeton-university',
                'city' => 'Princeton',
                'state' => 'NJ',
                'type' => 'Private',
                'tuition_in_state' => 60000,
                'tuition_out_state' => 60000,
                'website_url' => 'https://princeton.edu',
                'description' => 'Ivy League university excelling in Engineering, Humanities, Social Sciences, Natural Sciences, Public Affairs, and Computer Science.',
                'description_ar' => 'جامعة من رابطة آيفي ليغ تتميز في الهندسة، العلوم الإنسانية، العلوم الاجتماعية، العلوم الطبيعية، الشؤون العامة، وعلوم الكمبيوتر.',
                'colleges' => 'Engineering, Humanities, Social Sciences, Natural Sciences, Public Affairs, Computer Science',
                'scholarships' => 'Princeton Aid Program (no loans — 100% of need), Fulbright'
            ],
            
            // 6. Columbia University
            [
                'name_en' => 'Columbia University',
                'name_ar' => 'جامعة كولومبيا',
                'slug' => 'columbia-university',
                'city' => 'New York',
                'state' => 'NY',
                'type' => 'Private',
                'tuition_in_state' => 65000,
                'tuition_out_state' => 65000,
                'website_url' => 'https://columbia.edu',
                'description' => 'Ivy League university with prestigious programs in Law, Medicine, Business, Engineering, Journalism, International Affairs, and Public Health.',
                'description_ar' => 'جامعة من رابطة آيفي ليغ مع برامج مرموقة في القانون، الطب، الأعمال، الهندسة، الصحافة، الشؤون الدولية، والصحة العامة.',
                'colleges' => 'Law, Medicine, Business, Engineering, Journalism, International Affairs (SIPA), Public Health',
                'scholarships' => 'Columbia Need-Based Aid, Kluge Scholarship, Fulbright'
            ],
            
            // 7. University of Chicago
            [
                'name_en' => 'University of Chicago',
                'name_ar' => 'جامعة شيكاغو',
                'slug' => 'university-of-chicago',
                'city' => 'Chicago',
                'state' => 'IL',
                'type' => 'Private',
                'tuition_in_state' => 63000,
                'tuition_out_state' => 63000,
                'website_url' => 'https://uchicago.edu',
                'description' => 'Leading research university renowned for Economics, Law, Medicine, Business, Humanities, Social Sciences, and Public Policy programs.',
                'description_ar' => 'جامعة بحثية رائدة مشهورة ببرامج الاقتصاد، القانون، الطب، الأعمال، العلوم الإنسانية، العلوم الاجتماعية، والسياسات العامة.',
                'colleges' => 'Economics, Law, Medicine (Pritzker), Business (Booth), Humanities, Social Sciences, Public Policy',
                'scholarships' => 'UChicago Odyssey Scholarship, Provost Fellowship (PhD), Fulbright'
            ],
            
            // 8. University of Pennsylvania
            [
                'name_en' => 'University of Pennsylvania',
                'name_ar' => 'جامعة بنسلفانيا',
                'slug' => 'university-of-pennsylvania',
                'city' => 'Philadelphia',
                'state' => 'PA',
                'type' => 'Private',
                'tuition_in_state' => 64000,
                'tuition_out_state' => 64000,
                'website_url' => 'https://upenn.edu',
                'description' => 'Ivy League university with world-class Business (Wharton), Law, Medicine, Engineering, Arts & Sciences, Nursing, and Social Policy programs.',
                'description_ar' => 'جامعة من رابطة آيفي ليغ مع برامج عالمية المستوى في الأعمال (وارتون)، القانون، الطب، الهندسة، الآداب والعلوم، التمريض، والسياسات الاجتماعية.',
                'colleges' => 'Business (Wharton), Law, Medicine, Engineering, Arts & Sciences, Nursing, Social Policy',
                'scholarships' => 'Penn Grant (need-based — 100% need), Pennovation Scholarship, Fulbright'
            ],
            
            // 9. Duke University
            [
                'name_en' => 'Duke University',
                'name_ar' => 'جامعة ديوك',
                'slug' => 'duke-university',
                'city' => 'Durham',
                'state' => 'NC',
                'type' => 'Private',
                'tuition_in_state' => 62000,
                'tuition_out_state' => 62000,
                'website_url' => 'https://duke.edu',
                'description' => 'Elite research university with strong programs in Law, Medicine, Business, Engineering, Arts & Sciences, Public Policy, and Nursing.',
                'description_ar' => 'جامعة بحثية نخبوية مع برامج قوية في القانون، الطب، الأعمال، الهندسة، الآداب والعلوم، السياسات العامة، والتمريض.',
                'colleges' => 'Law, Medicine, Business (Fuqua), Engineering, Arts & Sciences, Public Policy, Nursing',
                'scholarships' => 'Duke Aid (100% need met), Robertson Scholars Leadership Program (fully funded), Fulbright'
            ],
            
            // 10. Cornell University
            [
                'name_en' => 'Cornell University',
                'name_ar' => 'جامعة كورنيل',
                'slug' => 'cornell-university',
                'city' => 'Ithaca',
                'state' => 'NY',
                'type' => 'Private',
                'tuition_in_state' => 62000,
                'tuition_out_state' => 62000,
                'website_url' => 'https://cornell.edu',
                'description' => 'Ivy League university offering comprehensive programs in Engineering, Agriculture, Law, Medicine, Business, Architecture, Veterinary Medicine, and Hotel Administration.',
                'description_ar' => 'جامعة من رابطة آيفي ليغ تقدم برامج شاملة في الهندسة، الزراعة، القانون، الطب، الأعمال، الهندسة المعمارية، الطب البيطري، وإدارة الفنادق.',
                'colleges' => 'Engineering, Agriculture, Law, Medicine, Business (Johnson), Architecture, Veterinary Medicine, Hotel Administration',
                'scholarships' => 'Cornell Need-Based Aid (~$62,000 avg), Presidential Research Scholarship, Fulbright'
            ],
            
            // 11. UC Berkeley
            [
                'name_en' => 'University of California, Berkeley',
                'name_ar' => 'جامعة كاليفورنيا، بركلي',
                'slug' => 'university-of-california-berkeley',
                'city' => 'Berkeley',
                'state' => 'CA',
                'type' => 'Public',
                'tuition_in_state' => 14000,
                'tuition_out_state' => 44000,
                'website_url' => 'https://berkeley.edu',
                'description' => 'Top public university with excellence in Engineering, Law, Business, Computer Science, Public Health, Journalism, and Information.',
                'description_ar' => 'أفضل جامعة عامة مع تميز في الهندسة، القانون، الأعمال، علوم الكمبيوتر، الصحة العامة، الصحافة، والمعلومات.',
                'colleges' => 'Engineering, Law, Business (Haas), Computer Science, Public Health, Journalism, Information',
                'scholarships' => 'Regents & Chancellor\'s Scholarship, Berkeley International Study Award, Fulbright'
            ],
            
            // 12. UCLA
            [
                'name_en' => 'University of California, Los Angeles',
                'name_ar' => 'جامعة كاليفورنيا، لوس أنجلوس',
                'slug' => 'university-of-california-los-angeles',
                'city' => 'Los Angeles',
                'state' => 'CA',
                'type' => 'Public',
                'tuition_in_state' => 13000,
                'tuition_out_state' => 43000,
                'website_url' => 'https://ucla.edu',
                'description' => 'Premier public university with strong programs in Medicine, Law, Engineering, Business, Arts, Education, Public Affairs, and Nursing.',
                'description_ar' => 'جامعة عامة رائدة مع برامج قوية في الطب، القانون، الهندسة، الأعمال، الفنون، التربية، الشؤون العامة، والتمريض.',
                'colleges' => 'Medicine, Law, Engineering, Business (Anderson), Arts, Education, Public Affairs, Nursing',
                'scholarships' => 'UCLA Regents Scholarship, International Award, Fulbright'
            ],
            
            // 13. Northwestern University
            [
                'name_en' => 'Northwestern University',
                'name_ar' => 'جامعة نورث وسترن',
                'slug' => 'northwestern-university',
                'city' => 'Evanston',
                'state' => 'IL',
                'type' => 'Private',
                'tuition_in_state' => 62000,
                'tuition_out_state' => 62000,
                'website_url' => 'https://northwestern.edu',
                'description' => 'Top research university with excellence in Engineering, Law, Medicine, Business, Journalism, Arts & Sciences, and Music.',
                'description_ar' => 'جامعة بحثية ممتازة مع تميز في الهندسة، القانون، الطب، الأعمال، الصحافة، الآداب والعلوم، والموسيقى.',
                'colleges' => 'Engineering, Law, Medicine, Business (Kellogg), Journalism (Medill), Arts & Sciences, Music',
                'scholarships' => 'Northwestern Need-Based Aid, Murphy Fellowship, Fulbright'
            ],
            
            // 14. Johns Hopkins University
            [
                'name_en' => 'Johns Hopkins University',
                'name_ar' => 'جامعة جونز هوبكنز',
                'slug' => 'johns-hopkins-university',
                'city' => 'Baltimore',
                'state' => 'MD',
                'type' => 'Private',
                'tuition_in_state' => 62000,
                'tuition_out_state' => 62000,
                'website_url' => 'https://jhu.edu',
                'description' => 'World-leading university with top-5 Medicine program, #1 globally Public Health, and excellence in Engineering, Arts & Sciences, and Nursing.',
                'description_ar' => 'جامعة رائدة عالميًا مع برنامج طب ضمن أفضل 5، الصحة العامة #1 عالميًا، وتميز في الهندسة، الآداب والعلوم، والتمريض.',
                'colleges' => 'Medicine (top-5 world), Public Health (Bloomberg — #1 globally), Engineering, Arts & Sciences, Nursing',
                'scholarships' => 'Hopkins Aid (100% need), Bloomberg Distinguished Professorship, Fulbright'
            ],
            
            // 15. Carnegie Mellon University
            [
                'name_en' => 'Carnegie Mellon University',
                'name_ar' => 'جامعة كارنيجي ميلون',
                'slug' => 'carnegie-mellon-university',
                'city' => 'Pittsburgh',
                'state' => 'PA',
                'type' => 'Private',
                'tuition_in_state' => 61000,
                'tuition_out_state' => 61000,
                'website_url' => 'https://cmu.edu',
                'description' => 'Technology powerhouse with #1 Computer Science program in USA, plus excellence in Engineering, Fine Arts, Business, Science, Architecture, and Public Policy.',
                'description_ar' => 'قوة تكنولوجية مع برنامج علوم الكمبيوتر #1 في أمريكا، بالإضافة إلى التميز في الهندسة، الفنون الجميلة، الأعمال، العلوم، الهندسة المعمارية، والسياسات العامة.',
                'colleges' => 'Computer Science (#1 USA), Engineering, Fine Arts, Business (Tepper), Science, Architecture, Public Policy',
                'scholarships' => 'CMU Presidential Scholarship, Need-Based Aid, Fulbright'
            ],
            
            // 16. University of Michigan
            [
                'name_en' => 'University of Michigan, Ann Arbor',
                'name_ar' => 'جامعة ميشيغان، آن أربور',
                'slug' => 'university-of-michigan-ann-arbor',
                'city' => 'Ann Arbor',
                'state' => 'MI',
                'type' => 'Public',
                'tuition_in_state' => 16000,
                'tuition_out_state' => 51000,
                'website_url' => 'https://umich.edu',
                'description' => 'Top public university with strong programs in Engineering, Business, Law, Medicine, Education, Music, Public Policy, and Nursing.',
                'description_ar' => 'أفضل جامعة عامة مع برامج قوية في الهندسة، الأعمال، القانون، الطب، التربية، الموسيقى، السياسات العامة، والتمريض.',
                'colleges' => 'Engineering, Business (Ross), Law, Medicine, Education, Music, Public Policy, Nursing',
                'scholarships' => 'Michigan Merit Award, Regents Merit Scholarship, Fulbright'
            ],
            
            // 17. University of Texas at Austin
            [
                'name_en' => 'University of Texas at Austin',
                'name_ar' => 'جامعة تكساس في أوستن',
                'slug' => 'university-of-texas-at-austin',
                'city' => 'Austin',
                'state' => 'TX',
                'type' => 'Public',
                'tuition_in_state' => 11000,
                'tuition_out_state' => 39000,
                'website_url' => 'https://utexas.edu',
                'description' => 'Leading public university with excellence in Engineering, Law, Business, Fine Arts, Communication, Natural Sciences, and Architecture.',
                'description_ar' => 'جامعة عامة رائدة مع تميز في الهندسة، القانون، الأعمال، الفنون الجميلة، الاتصال، العلوم الطبيعية، والهندسة المعمارية.',
                'colleges' => 'Engineering, Law, Business (McCombs), Fine Arts, Communication, Natural Sciences, Architecture',
                'scholarships' => 'Forty Acres Scholarship (full ride), Texas Excellence Award, Fulbright'
            ],
            
            // 18. New York University
            [
                'name_en' => 'New York University',
                'name_ar' => 'جامعة نيويورك',
                'slug' => 'new-york-university',
                'city' => 'New York',
                'state' => 'NY',
                'type' => 'Private',
                'tuition_in_state' => 60000,
                'tuition_out_state' => 60000,
                'website_url' => 'https://nyu.edu',
                'description' => 'Premier private university with strong programs in Business, Law, Medicine, Arts, Engineering, Education, and Global Studies.',
                'description_ar' => 'جامعة خاصة رائدة مع برامج قوية في الأعمال، القانون، الطب، الفنون، الهندسة، التربية، والدراسات العالمية.',
                'colleges' => 'Business (Stern), Law, Medicine, Arts, Engineering (Tandon), Education, Global Studies',
                'scholarships' => 'NYU Need-Based Aid, Global Pathways Scholarship, Fulbright'
            ],
            
            // 19. Georgetown University
            [
                'name_en' => 'Georgetown University',
                'name_ar' => 'جامعة جورجتاون',
                'slug' => 'georgetown-university',
                'city' => 'Washington',
                'state' => 'DC',
                'type' => 'Private',
                'tuition_in_state' => 60000,
                'tuition_out_state' => 60000,
                'website_url' => 'https://georgetown.edu',
                'description' => 'Leading university renowned for International Relations, Law, Medicine, Business, Public Policy, and Nursing programs.',
                'description_ar' => 'جامعة رائدة مشهورة ببرامج العلاقات الدولية، القانون، الطب، الأعمال، السياسات العامة، والتمريض.',
                'colleges' => 'International Relations (SFS), Law, Medicine, Business (McDonough), Public Policy, Nursing',
                'scholarships' => 'Georgetown Need-Based Aid, Regents Scholarship, Fulbright'
            ],
            
            // 20. University of Illinois Urbana-Champaign
            [
                'name_en' => 'University of Illinois Urbana-Champaign',
                'name_ar' => 'جامعة إلينوي في أوربانا-شامبين',
                'slug' => 'university-of-illinois-urbana-champaign',
                'city' => 'Champaign',
                'state' => 'IL',
                'type' => 'Public',
                'tuition_in_state' => 16000,
                'tuition_out_state' => 35000,
                'website_url' => 'https://illinois.edu',
                'description' => 'Top public university with excellence in Engineering, Computer Science, Business, Law, Medicine, Agriculture, Fine Arts, and Liberal Arts.',
                'description_ar' => 'أفضل جامعة عامة مع تميز في الهندسة، علوم الكمبيوتر، الأعمال، القانون، الطب، الزراعة، الفنون الجميلة، والآداب الحرة.',
                'colleges' => 'Engineering, Computer Science, Business (Gies), Law, Medicine, Agriculture, Fine Arts, Liberal Arts',
                'scholarships' => 'Illinois Distinguished Fellowship, Fulbright, Merit Awards'
            ],
            
            // 21. University of Washington
            [
                'name_en' => 'University of Washington',
                'name_ar' => 'جامعة واشنطن',
                'slug' => 'university-of-washington',
                'city' => 'Seattle',
                'state' => 'WA',
                'type' => 'Public',
                'tuition_in_state' => 12000,
                'tuition_out_state' => 39000,
                'website_url' => 'https://uw.edu',
                'description' => 'Leading public university with strong programs in Medicine, Engineering, Computer Science, Business, Law, Public Health, Education, and Social Work.',
                'description_ar' => 'جامعة عامة رائدة مع برامج قوية في الطب، الهندسة، علوم الكمبيوتر، الأعمال، القانون، الصحة العامة، التربية، والعمل الاجتماعي.',
                'colleges' => 'Medicine, Engineering, Computer Science, Business (Foster), Law, Public Health, Education, Social Work',
                'scholarships' => 'UW Merit Scholarship, Husky Promise, Fulbright'
            ],
            
            // 22. Georgia Institute of Technology
            [
                'name_en' => 'Georgia Institute of Technology',
                'name_ar' => 'معهد جورجيا للتكنولوجيا',
                'slug' => 'georgia-institute-of-technology',
                'city' => 'Atlanta',
                'state' => 'GA',
                'type' => 'Public',
                'tuition_in_state' => 12000,
                'tuition_out_state' => 33000,
                'website_url' => 'https://gatech.edu',
                'description' => 'Top technical university with excellence in Engineering, Computing, Business, Design, Sciences, Liberal Arts, and Public Policy.',
                'description_ar' => 'أفضل جامعة تقنية مع تميز في الهندسة، الحوسبة، الأعمال، التصميم، العلوم، الآداب الحرة، والسياسات العامة.',
                'colleges' => 'Engineering, Computing, Business (Scheller), Design, Sciences, Liberal Arts, Public Policy',
                'scholarships' => 'Georgia Tech Fellowship, Presidential Scholarship, Fulbright'
            ],
            
            // 23. Boston University
            [
                'name_en' => 'Boston University',
                'name_ar' => 'جامعة بوسطن',
                'slug' => 'boston-university',
                'city' => 'Boston',
                'state' => 'MA',
                'type' => 'Private',
                'tuition_in_state' => 60000,
                'tuition_out_state' => 60000,
                'website_url' => 'https://bu.edu',
                'description' => 'Major research university with strong programs in Medicine, Law, Engineering, Business, Communication, Arts & Sciences, Education, and Public Health.',
                'description_ar' => 'جامعة بحثية كبرى مع برامج قوية في الطب، القانون، الهندسة، الأعمال، الاتصال، الآداب والعلوم، التربية، والصحة العامة.',
                'colleges' => 'Medicine, Law, Engineering, Business (Questrom), Communication, Arts & Sciences, Education, Public Health',
                'scholarships' => 'BU Presidential Scholarship ($25,000/yr), Trustee Scholarship (full tuition), Fulbright'
            ],
            
            // 24. Vanderbilt University
            [
                'name_en' => 'Vanderbilt University',
                'name_ar' => 'جامعة فاندربيلت',
                'slug' => 'vanderbilt-university',
                'city' => 'Nashville',
                'state' => 'TN',
                'type' => 'Private',
                'tuition_in_state' => 58000,
                'tuition_out_state' => 58000,
                'website_url' => 'https://vanderbilt.edu',
                'description' => 'Elite research university with excellence in Medicine, Law, Engineering, Business, Arts & Science, Education, Nursing, and Divinity.',
                'description_ar' => 'جامعة بحثية نخبوية مع تميز في الطب، القانون، الهندسة، الأعمال، الآداب والعلوم، التربية، التمريض، واللاهوت.',
                'colleges' => 'Medicine, Law, Engineering, Business (Owen), Arts & Science, Education, Nursing, Divinity',
                'scholarships' => 'Cornelius Vanderbilt Scholarship (full ride), Ingram Scholarship, Fulbright'
            ],
            
            // 25. University of Notre Dame
            [
                'name_en' => 'University of Notre Dame',
                'name_ar' => 'جامعة نوتردام',
                'slug' => 'university-of-notre-dame',
                'city' => 'Notre Dame',
                'state' => 'IN',
                'type' => 'Private',
                'tuition_in_state' => 58000,
                'tuition_out_state' => 58000,
                'website_url' => 'https://nd.edu',
                'description' => 'Top Catholic university with strong programs in Law, Business, Engineering, Arts & Letters, Science, Architecture, and Education.',
                'description_ar' => 'أفضل جامعة كاثوليكية مع برامج قوية في القانون، الأعمال، الهندسة، الآداب والفنون، العلوم، الهندسة المعمارية، والتربية.',
                'colleges' => 'Law, Business (Mendoza), Engineering, Arts & Letters, Science, Architecture, Education',
                'scholarships' => 'Notre Dame Aid (100% of demonstrated need), Fulbright, Hesburgh-Yusko Scholars'
            ],
            
            // 26. Rice University
            [
                'name_en' => 'Rice University',
                'name_ar' => 'جامعة رايس',
                'slug' => 'rice-university',
                'city' => 'Houston',
                'state' => 'TX',
                'type' => 'Private',
                'tuition_in_state' => 53000,
                'tuition_out_state' => 53000,
                'website_url' => 'https://rice.edu',
                'description' => 'Leading research university with excellence in Engineering, Natural Sciences, Humanities, Social Sciences, Business, Architecture, and Music.',
                'description_ar' => 'جامعة بحثية رائدة مع تميز في الهندسة، العلوم الطبيعية، العلوم الإنسانية، العلوم الاجتماعية، الأعمال، الهندسة المعمارية، والموسيقى.',
                'colleges' => 'Engineering, Natural Sciences, Humanities, Social Sciences, Business (Jones), Architecture, Music',
                'scholarships' => 'Rice Need-Based Aid (full tuition for families <$130K), Fulbright, President\'s Award'
            ],
            
            // 27. Dartmouth College
            [
                'name_en' => 'Dartmouth College',
                'name_ar' => 'كلية دارتموث',
                'slug' => 'dartmouth-college',
                'city' => 'Hanover',
                'state' => 'NH',
                'type' => 'Private',
                'tuition_in_state' => 61000,
                'tuition_out_state' => 61000,
                'website_url' => 'https://dartmouth.edu',
                'description' => 'Ivy League college with excellence in Arts & Sciences, Engineering, Medicine, Business, and Education.',
                'description_ar' => 'كلية من رابطة آيفي ليغ مع تميز في الآداب والعلوم، الهندسة، الطب، الأعمال، والتربية.',
                'colleges' => 'Arts & Sciences, Engineering, Medicine, Business (Tuck), Education',
                'scholarships' => 'Dartmouth Aid (meets 100% need — includes travel for international students), Fulbright'
            ],
            
            // 28. Emory University
            [
                'name_en' => 'Emory University',
                'name_ar' => 'جامعة إيموري',
                'slug' => 'emory-university',
                'city' => 'Atlanta',
                'state' => 'GA',
                'type' => 'Private',
                'tuition_in_state' => 56000,
                'tuition_out_state' => 56000,
                'website_url' => 'https://emory.edu',
                'description' => 'Top research university with strong programs in Medicine, Law, Business, Arts & Sciences, Public Health, Nursing, and Theology.',
                'description_ar' => 'جامعة بحثية ممتازة مع برامج قوية في الطب، القانون، الأعمال، الآداب والعلوم، الصحة العامة، التمريض، واللاهوت.',
                'colleges' => 'Medicine, Law, Business (Goizueta), Arts & Sciences, Public Health, Nursing, Theology',
                'scholarships' => 'Emory Scholars Program, Need-Based Aid, Fulbright'
            ],
            
            // 29. Washington University in St. Louis
            [
                'name_en' => 'Washington University in St. Louis',
                'name_ar' => 'جامعة واشنطن في سانت لويس',
                'slug' => 'washington-university-in-st-louis',
                'city' => 'St. Louis',
                'state' => 'MO',
                'type' => 'Private',
                'tuition_in_state' => 58000,
                'tuition_out_state' => 58000,
                'website_url' => 'https://wustl.edu',
                'description' => 'Elite research university with excellence in Medicine, Law, Engineering, Business, Arts & Sciences, Architecture, and Social Work.',
                'description_ar' => 'جامعة بحثية نخبوية مع تميز في الطب، القانون، الهندسة، الأعمال، الآداب والعلوم، الهندسة المعمارية، والعمل الاجتماعي.',
                'colleges' => 'Medicine, Law, Engineering, Business (Olin), Arts & Sciences, Architecture, Social Work',
                'scholarships' => 'WashU Danforth Scholarship (full tuition), Fulbright, Need-Based Aid'
            ],
            
            // 30. UC San Diego
            [
                'name_en' => 'University of California, San Diego',
                'name_ar' => 'جامعة كاليفورنيا، سان دييغو',
                'slug' => 'university-of-california-san-diego',
                'city' => 'La Jolla',
                'state' => 'CA',
                'type' => 'Public',
                'tuition_in_state' => 14000,
                'tuition_out_state' => 44000,
                'website_url' => 'https://ucsd.edu',
                'description' => 'Top public university with excellence in Engineering, Medicine, Computer Science, Business, Social Sciences, and Arts & Humanities.',
                'description_ar' => 'أفضل جامعة عامة مع تميز في الهندسة، الطب، علوم الكمبيوتر، الأعمال، العلوم الاجتماعية، والآداب والعلوم الإنسانية.',
                'colleges' => 'Engineering, Medicine (School of Medicine), Computer Science, Business, Social Sciences, Arts & Humanities',
                'scholarships' => 'Regents Scholarship, Chancellor\'s Associates Scholarship, Fulbright'
            ],
            
            // 31. UNC Chapel Hill
            [
                'name_en' => 'University of North Carolina at Chapel Hill',
                'name_ar' => 'جامعة كارولينا الشمالية في تشابل هيل',
                'slug' => 'university-of-north-carolina-at-chapel-hill',
                'city' => 'Chapel Hill',
                'state' => 'NC',
                'type' => 'Public',
                'tuition_in_state' => 9000,
                'tuition_out_state' => 36000,
                'website_url' => 'https://unc.edu',
                'description' => 'Top public university with strong programs in Medicine, Law, Business, Public Health, Journalism, Arts & Sciences, and Education.',
                'description_ar' => 'أفضل جامعة عامة مع برامج قوية في الطب، القانون، الأعمال، الصحة العامة، الصحافة، الآداب والعلوم، والتربية.',
                'colleges' => 'Medicine, Law, Business (Kenan-Flagler), Public Health, Journalism, Arts & Sciences, Education',
                'scholarships' => 'Morehead-Cain Scholarship (fully funded), Carolina Covenant, Fulbright'
            ],
            
            // 32. University of Wisconsin-Madison
            [
                'name_en' => 'University of Wisconsin–Madison',
                'name_ar' => 'جامعة ويسكونسن-ماديسون',
                'slug' => 'university-of-wisconsin-madison',
                'city' => 'Madison',
                'state' => 'WI',
                'type' => 'Public',
                'tuition_in_state' => 11000,
                'tuition_out_state' => 38000,
                'website_url' => 'https://wisc.edu',
                'description' => 'Leading public university with excellence in Engineering, Law, Business, Medicine, Agriculture, Education, and Natural Sciences.',
                'description_ar' => 'جامعة عامة رائدة مع تميز في الهندسة، القانون، الأعمال، الطب، الزراعة، التربية، والعلوم الطبيعية.',
                'colleges' => 'Engineering, Law, Business (Wisconsin School), Medicine, Agriculture, Education, Natural Sciences',
                'scholarships' => 'Wisconsin Merit Scholarship, Fulbright, Graduate Fellowship'
            ],
            
            // 33. Tufts University
            [
                'name_en' => 'Tufts University',
                'name_ar' => 'جامعة تافتس',
                'slug' => 'tufts-university',
                'city' => 'Medford',
                'state' => 'MA',
                'type' => 'Private',
                'tuition_in_state' => 63000,
                'tuition_out_state' => 63000,
                'website_url' => 'https://tufts.edu',
                'description' => 'Top research university with strong programs in Arts & Sciences, Engineering, Medicine, Dental Medicine, Fletcher School, Nutrition, and Veterinary Medicine.',
                'description_ar' => 'جامعة بحثية ممتازة مع برامج قوية في الآداب والعلوم، الهندسة، الطب، طب الأسنان، مدرسة فليتشر، التغذية، والطب البيطري.',
                'colleges' => 'Arts & Sciences, Engineering, Medicine, Dental Medicine, Fletcher (Law & Diplomacy), Nutrition, Veterinary Medicine',
                'scholarships' => 'Tufts Need-Based Aid, Fulbright, Fletcher Dean\'s Award'
            ],
            
            // 34. University of Rochester
            [
                'name_en' => 'University of Rochester',
                'name_ar' => 'جامعة روتشستر',
                'slug' => 'university-of-rochester',
                'city' => 'Rochester',
                'state' => 'NY',
                'type' => 'Private',
                'tuition_in_state' => 60000,
                'tuition_out_state' => 60000,
                'website_url' => 'https://rochester.edu',
                'description' => 'Leading research university with excellence in Medicine, Engineering, Arts & Sciences, Business, Music (Eastman), Education, and Nursing.',
                'description_ar' => 'جامعة بحثية رائدة مع تميز في الطب، الهندسة، الآداب والعلوم، الأعمال، الموسيقى (إيستمان)، التربية، والتمريض.',
                'colleges' => 'Medicine, Engineering, Arts & Sciences, Business (Simon), Music (Eastman), Education, Nursing',
                'scholarships' => 'Rochester Achievement Award, Fulbright, Dean\'s Scholarship'
            ],
            
            // 35. Case Western Reserve University
            [
                'name_en' => 'Case Western Reserve University',
                'name_ar' => 'جامعة كيس وسترن ريزرف',
                'slug' => 'case-western-reserve-university',
                'city' => 'Cleveland',
                'state' => 'OH',
                'type' => 'Private',
                'tuition_in_state' => 56000,
                'tuition_out_state' => 56000,
                'website_url' => 'https://case.edu',
                'description' => 'Top research university with excellence in Engineering, Medicine, Law, Business, Arts & Sciences, Dental Medicine, and Nursing.',
                'description_ar' => 'جامعة بحثية ممتازة مع تميز في الهندسة، الطب، القانون، الأعمال، الآداب والعلوم، طب الأسنان، والتمريض.',
                'colleges' => 'Engineering, Medicine, Law, Business (Weatherhead), Arts & Sciences, Dental Medicine, Nursing',
                'scholarships' => 'Merit Scholarship ($25,000–full tuition), Fulbright, Dean\'s Award'
            ],
            
            // 36. Boston College
            [
                'name_en' => 'Boston College',
                'name_ar' => 'كلية بوسطن',
                'slug' => 'boston-college',
                'city' => 'Chestnut Hill',
                'state' => 'MA',
                'type' => 'Private',
                'tuition_in_state' => 62000,
                'tuition_out_state' => 62000,
                'website_url' => 'https://bc.edu',
                'description' => 'Top Catholic university with strong programs in Arts & Sciences, Business, Education, Law, Nursing, Social Work, and Theology.',
                'description_ar' => 'أفضل جامعة كاثوليكية مع برامج قوية في الآداب والعلوم، الأعمال، التربية، القانون، التمريض، العمل الاجتماعي، واللاهوت.',
                'colleges' => 'Arts & Sciences, Business (Carroll), Education, Law, Nursing, Social Work, Theology',
                'scholarships' => 'BC Presidential Scholarship, Need-Based Aid, Fulbright'
            ],
            
            // 37. Purdue University
            [
                'name_en' => 'Purdue University',
                'name_ar' => 'جامعة بوردو',
                'slug' => 'purdue-university',
                'city' => 'West Lafayette',
                'state' => 'IN',
                'type' => 'Public',
                'tuition_in_state' => 10000,
                'tuition_out_state' => 28000,
                'website_url' => 'https://purdue.edu',
                'description' => 'Top engineering university (#5 USA) with excellence in Computer Science, Agriculture, Business, Education, Liberal Arts, and Pharmacy.',
                'description_ar' => 'أفضل جامعة هندسية (#5 أمريكا) مع تميز في علوم الكمبيوتر، الزراعة، الأعمال، التربية، الآداب الحرة، والصيدلة.',
                'colleges' => 'Engineering (#5 USA), Computer Science, Agriculture, Business (Krannert), Education, Liberal Arts, Pharmacy',
                'scholarships' => 'Purdue Promise, Merit Scholarship, Fulbright'
            ],
            
            // 38. Ohio State University
            [
                'name_en' => 'Ohio State University',
                'name_ar' => 'جامعة أوهايو',
                'slug' => 'ohio-state-university',
                'city' => 'Columbus',
                'state' => 'OH',
                'type' => 'Public',
                'tuition_in_state' => 12000,
                'tuition_out_state' => 33000,
                'website_url' => 'https://osu.edu',
                'description' => 'Major public university with strong programs in Engineering, Medicine, Law, Business, Education, Pharmacy, Agriculture, and Nursing.',
                'description_ar' => 'جامعة عامة كبرى مع برامج قوية في الهندسة، الطب، القانون، الأعمال، التربية، الصيدلة، الزراعة، والتمريض.',
                'colleges' => 'Engineering, Medicine, Law, Business (Fisher), Education, Pharmacy, Agriculture, Nursing',
                'scholarships' => 'Eminence Fellowship, Provost Scholarship, Fulbright'
            ],
            
            // 39. Penn State University
            [
                'name_en' => 'Penn State University',
                'name_ar' => 'جامعة بنسلفانيا',
                'slug' => 'penn-state-university',
                'city' => 'University Park',
                'state' => 'PA',
                'type' => 'Public',
                'tuition_in_state' => 18000,
                'tuition_out_state' => 37000,
                'website_url' => 'https://psu.edu',
                'description' => 'Leading public university with excellence in Engineering, Business, Law, Medicine, Agriculture, Liberal Arts, Education, and Science.',
                'description_ar' => 'جامعة عامة رائدة مع تميز في الهندسة، الأعمال، القانون، الطب، الزراعة، الآداب الحرة، التربية، والعلوم.',
                'colleges' => 'Engineering, Business (Smeal), Law, Medicine, Agriculture, Liberal Arts, Education, Science',
                'scholarships' => 'Penn State Academic Excellence Award, Fulbright, Schreyer Honors Scholarship'
            ],
            
            // 40. University of Southern California
            [
                'name_en' => 'University of Southern California',
                'name_ar' => 'جامعة كاليفورنيا الجنوبية',
                'slug' => 'university-of-southern-california',
                'city' => 'Los Angeles',
                'state' => 'CA',
                'type' => 'Private',
                'tuition_in_state' => 62000,
                'tuition_out_state' => 62000,
                'website_url' => 'https://usc.edu',
                'description' => 'Premier private university with excellence in Engineering, Business, Law, Medicine, Cinematic Arts (#1 film school), and Architecture.',
                'description_ar' => 'جامعة خاصة رائدة مع تميز في الهندسة، الأعمال، القانون، الطب، الفنون السينمائية (#1 مدرسة أفلام)، والهندسة المعمارية.',
                'colleges' => 'Engineering, Business (Marshall), Law, Medicine (Keck), Cinematic Arts (#1 film school), Architecture',
                'scholarships' => 'USC Trustee Scholarship (full tuition), Presidential Scholarship, Fulbright'
            ],
            
            // 41. Berea College
            [
                'name_en' => 'Berea College',
                'name_ar' => 'كلية بيريا',
                'slug' => 'berea-college',
                'city' => 'Berea',
                'state' => 'KY',
                'type' => 'Private',
                'tuition_in_state' => 0,
                'tuition_out_state' => 0,
                'website_url' => 'https://berea.edu',
                'description' => 'Unique no-tuition college offering programs in Agriculture, Arts, Business, Computer Science, Education, Nursing, and Technology.',
                'description_ar' => 'كلية فريدة بدون رسوم دراسية تقدم برامج في الزراعة، الفنون، الأعمال، علوم الكمبيوتر، التربية، التمريض، والتكنولوجيا.',
                'colleges' => 'Agriculture, Arts, Business, Computer Science, Education, Nursing, Technology',
                'scholarships' => 'Berea College Scholarship — 100% of tuition for ALL students (fully funded for all admitted)'
            ],
            
            // 42. Clark University
            [
                'name_en' => 'Clark University',
                'name_ar' => 'جامعة كلارك',
                'slug' => 'clark-university',
                'city' => 'Worcester',
                'state' => 'MA',
                'type' => 'Private',
                'tuition_in_state' => 49000,
                'tuition_out_state' => 49000,
                'website_url' => 'https://clark.edu',
                'description' => 'Research university with strong programs in Arts & Sciences, Business, Education, Geography, Psychology, and Computer Science.',
                'description_ar' => 'جامعة بحثية مع برامج قوية في الآداب والعلوم، الأعمال، التربية، الجغرافيا، علم النفس، وعلوم الكمبيوتر.',
                'colleges' => 'Arts & Sciences, Business (GSOM), Education, Geography, Psychology, Computer Science',
                'scholarships' => 'Clark Presidential Scholarship ($15,000–$25,000/yr for 4 years), Onsi Sawiris Scholarship (fully funded)'
            ],
            
            // 43. Amherst College
            [
                'name_en' => 'Amherst College',
                'name_ar' => 'كلية أمهرست',
                'slug' => 'amherst-college',
                'city' => 'Amherst',
                'state' => 'MA',
                'type' => 'Private',
                'tuition_in_state' => 63000,
                'tuition_out_state' => 63000,
                'website_url' => 'https://amherst.edu',
                'description' => 'Top liberal arts college offering comprehensive programs across all majors with focus on undergraduate education.',
                'description_ar' => 'أفضل كلية للآداب الحرة تقدم برامج شاملة في جميع التخصصات مع التركيز على التعليم الجامعي.',
                'colleges' => 'Liberal Arts (all majors)',
                'scholarships' => 'Amherst Need-Based Aid (meets 100% — no loans for international students), Fulbright'
            ],
            
            // 44. Brandeis University
            [
                'name_en' => 'Brandeis University',
                'name_ar' => 'جامعة برانديز',
                'slug' => 'brandeis-university',
                'city' => 'Waltham',
                'state' => 'MA',
                'type' => 'Private',
                'tuition_in_state' => 60000,
                'tuition_out_state' => 60000,
                'website_url' => 'https://brandeis.edu',
                'description' => 'Leading research university with excellence in Arts & Sciences, International Business, Health & Human Services, and Graduate Professional Studies.',
                'description_ar' => 'جامعة بحثية رائدة مع تميز في الآداب والعلوم، الأعمال الدولية، الصحة والخدمات الإنسانية، والدراسات المهنية العليا.',
                'colleges' => 'Arts & Sciences, International Business, Health & Human Services, Graduate Professional Studies',
                'scholarships' => 'Wien International Scholarship (WISP — meets full demonstrated need), Fulbright'
            ],
            
            // 45. University of Minnesota
            [
                'name_en' => 'University of Minnesota',
                'name_ar' => 'جامعة مينيسوتا',
                'slug' => 'university-of-minnesota',
                'city' => 'Minneapolis',
                'state' => 'MN',
                'type' => 'Public',
                'tuition_in_state' => 15000,
                'tuition_out_state' => 32000,
                'website_url' => 'https://umn.edu',
                'description' => 'Major research university with strong programs in Medicine, Law, Business, Engineering, Education, Liberal Arts, Public Health, and Dentistry.',
                'description_ar' => 'جامعة بحثية كبرى مع برامج قوية في الطب، القانون، الأعمال، الهندسة، التربية، الآداب الحرة، الصحة العامة، وطب الأسنان.',
                'colleges' => 'Medicine, Law, Business (Carlson), Engineering, Education, Liberal Arts, Public Health, Dentistry',
                'scholarships' => 'Gold Scholarship, Fulbright, Graduate School Fellowship'
            ],
            
            // 46. Michigan State University
            [
                'name_en' => 'Michigan State University',
                'name_ar' => 'جامعة ميتشغان',
                'slug' => 'michigan-state-university',
                'city' => 'East Lansing',
                'state' => 'MI',
                'type' => 'Public',
                'tuition_in_state' => 15000,
                'tuition_out_state' => 40000,
                'website_url' => 'https://msu.edu',
                'description' => 'Leading university with #1 Agriculture program in USA, plus excellence in Engineering, Business, Law, Medicine, Education, and Natural Sciences.',
                'description_ar' => 'جامعة رائدة مع برنامج الزراعة #1 في أمريكا، بالإضافة إلى التميز في الهندسة، الأعمال، القانون، الطب، التربية، والعلوم الطبيعية.',
                'colleges' => 'Agriculture (#1 USA), Engineering, Business (Broad), Law, Medicine, Education, Natural Sciences',
                'scholarships' => 'Alumni Distinguished Scholarship, Fulbright, MSU Global Impact Award'
            ],
            
            // 47. University of Virginia
            [
                'name_en' => 'University of Virginia',
                'name_ar' => 'جامعة فيرجينيا',
                'slug' => 'university-of-virginia',
                'city' => 'Charlottesville',
                'state' => 'VA',
                'type' => 'Public',
                'tuition_in_state' => 18000,
                'tuition_out_state' => 52000,
                'website_url' => 'https://virginia.edu',
                'description' => 'Top public university with excellence in Law (top-5), Business, Medicine, Engineering, Arts & Sciences, Education, and Architecture.',
                'description_ar' => 'أفضل جامعة عامة مع تميز في القانون (أفضل 5)، الأعمال، الطب، الهندسة، الآداب والعلوم، التربية، والهندسة المعمارية.',
                'colleges' => 'Law (top-5), Business (Darden), Medicine, Engineering, Arts & Sciences, Education, Architecture',
                'scholarships' => 'Jefferson Scholars (fully funded), Echols Scholars, Fulbright'
            ],
            
            // 48. Tulane University
            [
                'name_en' => 'Tulane University',
                'name_ar' => 'جامعة تولين',
                'slug' => 'tulane-university',
                'city' => 'New Orleans',
                'state' => 'LA',
                'type' => 'Private',
                'tuition_in_state' => 60000,
                'tuition_out_state' => 60000,
                'website_url' => 'https://tulane.edu',
                'description' => 'Leading research university with strong programs in Medicine, Law, Business, Engineering, Liberal Arts, Public Health, and Architecture.',
                'description_ar' => 'جامعة بحثية رائدة مع برامج قوية في الطب، القانون، الأعمال، الهندسة، الآداب الحرة، الصحة العامة، والهندسة المعمارية.',
                'colleges' => 'Medicine, Law, Business (Freeman), Engineering, Liberal Arts, Public Health, Architecture',
                'scholarships' => 'Tulane Merit Scholarship ($25,000–full tuition), Fulbright, Dean\'s Honor Award'
            ],
            
            // 49. University of Pittsburgh
            [
                'name_en' => 'University of Pittsburgh',
                'name_ar' => 'جامعة بيتسبرغ',
                'slug' => 'university-of-pittsburgh',
                'city' => 'Pittsburgh',
                'state' => 'PA',
                'type' => 'Public',
                'tuition_in_state' => 20000,
                'tuition_out_state' => 36000,
                'website_url' => 'https://pitt.edu',
                'description' => 'Major research university with excellence in Medicine, Law, Business, Engineering, Arts & Sciences, Education, Public Health, and Dental Medicine.',
                'description_ar' => 'جامعة بحثية كبرى مع تميز في الطب، القانون، الأعمال، الهندسة، الآداب والعلوم، التربية، الصحة العامة، وطب الأسنان.',
                'colleges' => 'Medicine, Law, Business (Katz), Engineering, Arts & Sciences, Education, Public Health, Dental Medicine',
                'scholarships' => 'Chancellor\'s Scholarship, Pitt Merit Award, Fulbright'
            ],
            
            // 50. American University
            [
                'name_en' => 'American University',
                'name_ar' => 'الجامعة الأمريكية',
                'slug' => 'american-university',
                'city' => 'Washington',
                'state' => 'DC',
                'type' => 'Private',
                'tuition_in_state' => 52000,
                'tuition_out_state' => 52000,
                'website_url' => 'https://american.edu',
                'description' => 'Leading university with excellence in International Relations, Law, Business, Communication, Public Affairs, and Education.',
                'description_ar' => 'جامعة رائدة مع تميز في العلاقات الدولية، القانون، الأعمال، الاتصال، الشؤون العامة، والتربية.',
                'colleges' => 'International Relations (SIS), Law, Business (Kogod), Communication, Public Affairs, Education',
                'scholarships' => 'AU Emerging Global Leader Scholarship (fully funded for one international student annually), Fulbright'
            ],
            
            // Russian Universities
            // 51. Peoples' Friendship University of Russia
            [
                'name_en' => 'Peoples\' Friendship University of Russia (RUDN)',
                'name_ar' => 'جامعة الصداقة بين الشعوب الروسية',
                'slug' => 'peoples-friendship-university-of-russia-rudn',
                'city' => 'Moscow',
                'state' => '',
                'type' => 'Public',
                'tuition_in_state' => 2500,
                'tuition_out_state' => 5500,
                'website_url' => 'https://rudn.ru',
                'description' => 'Leading Russian university with comprehensive programs in Medicine, Engineering, Ecology, Economics, Law, Humanities, Sciences, Agriculture, and IT.',
                'description_ar' => 'جامعة روسية رائدة مع برامج شاملة في الطب، الهندسة، البيئة، الاقتصاد، القانون، العلوم الإنسانية، العلوم، الزراعة، وتكنولوجيا المعلومات.',
                'colleges' => 'Medicine, Engineering, Ecology, Economics, Law, Humanities, Sciences, Agriculture, IT',
                'scholarships' => 'Russian Government Scholarship (fully funded), Open Doors Scholarship, RUDN Open Olympiad'
            ],
            
            // 52. Peter the Great St. Petersburg Polytechnic University
            [
                'name_en' => 'Peter the Great St. Petersburg Polytechnic University (SPbPU)',
                'name_ar' => 'جامعة سانت بطرسبرغ البوليتكنيكية بيتر العظيم',
                'slug' => 'peter-the-great-st-petersburg-polytechnic-university-spbpu',
                'city' => 'St. Petersburg',
                'state' => '',
                'type' => 'Public',
                'tuition_in_state' => 2500,
                'tuition_out_state' => 4500,
                'website_url' => 'https://spbstu.ru',
                'description' => 'Top Russian technical university with excellence in Engineering, Computer Science, Applied Mathematics, Economics, Physics, Mechanics, Architecture, and Biomedical Engineering.',
                'description_ar' => 'أفضل جامعة تقنية روسية مع تميز في الهندسة، علوم الكمبيوتر، الرياضيات التطبيقية، الاقتصاد، الفيزياء، الميكانيكا، الهندسة المعمارية، والهندسة الطبية الحيوية.',
                'colleges' => 'Engineering, Computer Science, Applied Mathematics, Economics, Physics, Mechanics, Architecture, Biomedical Engineering',
                'scholarships' => 'Russian Government Scholarship, Open Doors Scholarship, SPbPU Merit Scholarship'
            ],
            
            // 53. National Research Tomsk Polytechnic University
            [
                'name_en' => 'National Research Tomsk Polytechnic University (TPU)',
                'name_ar' => 'جامعة تومسك البوليتكنيكية للأبحاث الوطنية',
                'slug' => 'national-research-tomsk-polytechnic-university-tpu',
                'city' => 'Tomsk',
                'state' => '',
                'type' => 'Public',
                'tuition_in_state' => 2000,
                'tuition_out_state' => 4000,
                'website_url' => 'https://tpu.ru',
                'description' => 'Leading Russian technical university with excellence in Engineering, Physics, Chemistry, Computer Science, Natural Resources, Electrical Engineering, and Geological Exploration.',
                'description_ar' => 'جامعة تقنية روسية رائدة مع تميز في الهندسة، الفيزياء، الكيمياء، علوم الكمبيوتر، الموارد الطبيعية، الهندسة الكهربائية، والاستكشاف الجيولوجي.',
                'colleges' => 'Engineering, Physics, Chemistry, Computer Science, Natural Resources, Electrical Engineering, Geological Exploration',
                'scholarships' => 'Russian Government Scholarship (fully funded), TPU Merit Scholarship'
            ]
        ];
        
        $createdCount = 0;
        foreach ($universities as $universityData) {
            // Check if university already exists
            $existingUniversity = University::where('slug', $universityData['slug'])->first();
            if ($existingUniversity) {
                echo "❌ Skipped: {$universityData['name_en']} (already exists)\n";
                continue;
            }
            
            // Create university
            $university = University::create([
                'country_id' => $country->id,
                'name_en' => $universityData['name_en'],
                'name_ar' => $universityData['name_ar'],
                'slug' => $universityData['slug'],
                'city' => $universityData['city'],
                'type' => $universityData['type'],
                'tuition_in_state' => $universityData['tuition_in_state'],
                'tuition_out_state' => $universityData['tuition_out_state'],
                'website_url' => $universityData['website_url'],
                'email' => 'info@' . $universityData['slug'] . '.edu',
                'description' => $universityData['description'],
                'description_ar' => $universityData['description_ar'],
                'is_active' => true,
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published',
                'views_count' => 0,
                'saves_count' => 0,
            ]);
            
            echo "✅ Created: {$universityData['name_en']}\n";
            $createdCount++;
        }
        
        echo "Top US Universities seeded: {$createdCount}\n";
    }
}
