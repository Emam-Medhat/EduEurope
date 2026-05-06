<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\University;
use App\Models\Scholarship;
use App\Models\Degree;

class CompleteDatabaseSeederFixed extends Seeder
{
    public function run(): void
    {
        echo "=== COMPLETE DATABASE SEEDER (FIXED) ===\n\n";
        
        // First seed countries
        $this->seedCountries();
        
        // Then seed universities
        $this->seedUniversities();
        
        // Finally seed scholarships
        $this->seedScholarships();
        
        echo "\n=== SEEDING COMPLETE ===\n";
    }
    
    private function seedCountries()
    {
        echo "Seeding countries...\n";
        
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
            ['name_en' => 'Iceland', 'name_ar' => 'أيسلندا', 'code' => 'IS', 'region' => 'Europe', 'tuition_currency' => 'ISK', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/is.png'],
            ['name_en' => 'Ireland', 'name_ar' => 'أيرلندا', 'code' => 'IE', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/ie.png'],
            ['name_en' => 'Italy', 'name_ar' => 'إيطاليا', 'code' => 'IT', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/it.png'],
            ['name_en' => 'Latvia', 'name_ar' => 'لاتفيا', 'code' => 'LV', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/lv.png'],
            ['name_en' => 'Lithuania', 'name_ar' => 'ليتوانيا', 'code' => 'LT', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/lt.png'],
            ['name_en' => 'Luxembourg', 'name_ar' => 'لوكسمبورغ', 'code' => 'LU', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/lu.png'],
            ['name_en' => 'Malta', 'name_ar' => 'مالطا', 'code' => 'MT', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/mt.png'],
            ['name_en' => 'Moldova', 'name_ar' => 'مولدوفا', 'code' => 'MD', 'region' => 'Europe', 'tuition_currency' => 'MDL', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/md.png'],
            ['name_en' => 'Montenegro', 'name_ar' => 'الجبل الأسود', 'code' => 'ME', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/me.png'],
            ['name_en' => 'Netherlands', 'name_ar' => 'هولندا', 'code' => 'NL', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/nl.png'],
            ['name_en' => 'North Macedonia', 'name_ar' => 'مقدونيا الشمالية', 'code' => 'MK', 'region' => 'Europe', 'tuition_currency' => 'MKD', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/mk.png'],
            ['name_en' => 'Norway', 'name_ar' => 'النرويج', 'code' => 'NO', 'region' => 'Europe', 'tuition_currency' => 'NOK', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/no.png'],
            ['name_en' => 'Poland', 'name_ar' => 'بولندا', 'code' => 'PL', 'region' => 'Europe', 'tuition_currency' => 'PLN', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/pl.png'],
            ['name_en' => 'Portugal', 'name_ar' => 'البرتغال', 'code' => 'PT', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/pt.png'],
            ['name_en' => 'Romania', 'name_ar' => 'رومانيا', 'code' => 'RO', 'region' => 'Europe', 'tuition_currency' => 'RON', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/ro.png'],
            ['name_en' => 'Serbia', 'name_ar' => 'صربيا', 'code' => 'RS', 'region' => 'Europe', 'tuition_currency' => 'RSD', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/rs.png'],
            ['name_en' => 'Slovakia', 'name_ar' => 'سلوفاكيا', 'code' => 'SK', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/sk.png'],
            ['name_en' => 'Slovenia', 'name_ar' => 'سلوفينيا', 'code' => 'SI', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => false, 'flag_url' => 'https://flagcdn.com/w320/si.png'],
            ['name_en' => 'Spain', 'name_ar' => 'إسبانيا', 'code' => 'ES', 'region' => 'Europe', 'tuition_currency' => 'EUR', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/es.png'],
            ['name_en' => 'Sweden', 'name_ar' => 'السويد', 'code' => 'SE', 'region' => 'Europe', 'tuition_currency' => 'SEK', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/se.png'],
            ['name_en' => 'Switzerland', 'name_ar' => 'سويسرا', 'code' => 'CH', 'region' => 'Europe', 'tuition_currency' => 'CHF', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/ch.png'],
            ['name_en' => 'United Kingdom', 'name_ar' => 'المملكة المتحدة', 'code' => 'GB', 'region' => 'Europe', 'tuition_currency' => 'GBP', 'is_active' => true, 'is_featured' => true, 'flag_url' => 'https://flagcdn.com/w320/gb.png'],
        ];
        
        foreach ($countries as $countryData) {
            Country::create($countryData);
        }
        
        echo "✅ Countries seeded: " . count($countries) . "\n";
    }
    
    private function seedUniversities()
    {
        echo "Seeding universities...\n";
        
        $universities = [
            // Germany
            ['name_en' => 'Ludwig Maximilian University Munich (LMU)', 'name_ar' => 'جامعة لودفيغ ماكسيميليان ميونخ', 'country_name' => 'Germany', 'city' => 'Munich', 'type' => 'public', 'website_url' => 'https://www.lmu.de/en/', 'description' => 'One of Europe\'s premier research universities with a long tradition of academic excellence.'],
            ['name_en' => 'Technical University of Munich (TUM)', 'name_ar' => 'جامعة ميونخ التقنية', 'country_name' => 'Germany', 'city' => 'Munich', 'type' => 'public', 'website_url' => 'https://www.tum.de/en/', 'description' => 'Germany\'s top-ranked university for engineering and technology.'],
            ['name_en' => 'Heidelberg University', 'name_ar' => 'جامعة هايدلبرغ', 'country_name' => 'Germany', 'city' => 'Heidelberg', 'type' => 'public', 'website_url' => 'https://www.uni-heidelberg.de/en/', 'description' => 'Germany\'s oldest university and one of the world\'s oldest surviving universities.'],
            ['name_en' => 'Humboldt University of Berlin', 'name_ar' => 'جامعة هومبولت برلين', 'country_name' => 'Germany', 'city' => 'Berlin', 'type' => 'public', 'website_url' => 'https://www.hu-berlin.de/en/', 'description' => 'One of Berlin\'s oldest universities, known for its humanities and social sciences programs.'],
            ['name_en' => 'Free University of Berlin', 'name_ar' => 'جامعة برلين الحرة', 'country_name' => 'Germany', 'city' => 'Berlin', 'type' => 'public', 'website_url' => 'https://www.fu-berlin.de/en/', 'description' => 'Leading research university in Berlin with strong international focus.'],
            
            // United Kingdom
            ['name_en' => 'University of Oxford', 'name_ar' => 'جامعة أكسفورد', 'country_name' => 'United Kingdom', 'city' => 'Oxford', 'type' => 'public', 'website_url' => 'https://www.ox.ac.uk/', 'description' => 'The oldest university in the English-speaking world and one of the world\'s most prestigious institutions.'],
            ['name_en' => 'University of Cambridge', 'name_ar' => 'جامعة كامبريدج', 'country_name' => 'United Kingdom', 'city' => 'Cambridge', 'type' => 'public', 'website_url' => 'https://www.cam.ac.uk/', 'description' => 'One of the world\'s oldest and most prestigious universities.'],
            ['name_en' => 'Imperial College London', 'name_ar' => 'كلية إمبريال لندن', 'country_name' => 'United Kingdom', 'city' => 'London', 'type' => 'public', 'website_url' => 'https://www.imperial.ac.uk/', 'description' => 'World-leading university focusing on science, engineering, medicine, and business.'],
            ['name_en' => 'University College London (UCL)', 'name_ar' => 'كلية لندن الجامعية', 'country_name' => 'United Kingdom', 'city' => 'London', 'type' => 'public', 'website_url' => 'https://www.ucl.ac.uk/', 'description' => 'London\'s global university with excellence in research and education.'],
            ['name_en' => 'London School of Economics (LSE)', 'name_ar' => 'كلية لندن للاقتصاد', 'country_name' => 'United Kingdom', 'city' => 'London', 'type' => 'public', 'website_url' => 'https://www.lse.ac.uk/', 'description' => 'World-leading social science university specializing in economics, politics, and law.'],
            
            // France
            ['name_en' => 'Sorbonne University', 'name_ar' => 'جامعة السوربون', 'country_name' => 'France', 'city' => 'Paris', 'type' => 'public', 'website_url' => 'https://www.sorbonne-universite.fr/en/', 'description' => 'France\'s most prestigious university with excellence in humanities, sciences, and medicine.'],
            ['name_en' => 'École Polytechnique', 'name_ar' => 'المدرسة المتعددة التقنيات', 'country_name' => 'France', 'city' => 'Palaiseau', 'type' => 'public', 'website_url' => 'https://www.polytechnique.edu/en/', 'description' => 'France\'s leading engineering and technology institute.'],
            ['name_en' => 'HEC Paris', 'name_ar' => 'HEC باريس', 'country_name' => 'France', 'city' => 'Jouy-en-Josas', 'type' => 'private', 'website_url' => 'https://www.hec.edu/', 'description' => 'Europe\'s leading business school and one of the top business schools worldwide.'],
            ['name_en' => 'Sciences Po Paris', 'name_ar' => 'معهد العلوم السياسية باريس', 'country_name' => 'France', 'city' => 'Paris', 'type' => 'public', 'website_url' => 'https://www.sciencespo.fr/en/', 'description' => 'France\'s premier institution for social sciences and international relations.'],
            
            // Netherlands
            ['name_en' => 'University of Amsterdam', 'name_ar' => 'جامعة أمستردام', 'country_name' => 'Netherlands', 'city' => 'Amsterdam', 'type' => 'public', 'website_url' => 'https://www.uva.nl/en/', 'description' => 'One of Europe\'s largest universities with excellent research and teaching.'],
            ['name_en' => 'Delft University of Technology', 'name_ar' => 'جامعة دلفت للتكنولوجيا', 'country_name' => 'Netherlands', 'city' => 'Delft', 'type' => 'public', 'website_url' => 'https://www.tudelft.nl/en/', 'description' => 'The largest and oldest Dutch public technical university.'],
            ['name_en' => 'Leiden University', 'name_ar' => 'جامعة لايدن', 'country_name' => 'Netherlands', 'city' => 'Leiden', 'type' => 'public', 'website_url' => 'https://www.universiteitleiden.nl/en/', 'description' => 'The oldest university in the Netherlands with strong international reputation.'],
            ['name_en' => 'Utrecht University', 'name_ar' => 'جامعة أوتريخت', 'country_name' => 'Netherlands', 'city' => 'Utrecht', 'type' => 'public', 'website_url' => 'https://www.uu.nl/en/', 'description' => 'One of the oldest universities in the Netherlands with excellence in research.'],
            
            // Switzerland
            ['name_en' => 'ETH Zurich', 'name_ar' => 'المعهد الفيدرالي السويسري للتكنولوجيا زيورخ', 'country_name' => 'Switzerland', 'city' => 'Zurich', 'type' => 'public', 'website_url' => 'https://ethz.ch/en/', 'description' => 'One of the world\'s leading universities in science and technology.'],
            ['name_en' => 'École Polytechnique Fédérale de Lausanne (EPFL)', 'name_ar' => 'المدرسة المتعددة التقنيات الفيدرالية في لوزان', 'country_name' => 'Switzerland', 'city' => 'Lausanne', 'type' => 'public', 'website_url' => 'https://www.epfl.ch/en/', 'description' => 'Switzerland\'s second-largest university and leading research institution.'],
            ['name_en' => 'University of Zurich', 'name_ar' => 'جامعة زيورخ', 'country_name' => 'Switzerland', 'city' => 'Zurich', 'type' => 'public', 'website_url' => 'https://www.uzh.ch/en/', 'description' => 'Switzerland\'s largest university with excellence in research and teaching.'],
            ['name_en' => 'University of Geneva', 'name_ar' => 'جامعة جنيف', 'country_name' => 'Switzerland', 'city' => 'Geneva', 'type' => 'public', 'website_url' => 'https://www.unige.ch/en/', 'description' => 'One of Switzerland\'s leading universities with strong international focus.'],
            
            // Sweden
            ['name_en' => 'Lund University', 'name_ar' => 'جامعة لوند', 'country_name' => 'Sweden', 'city' => 'Lund', 'type' => 'public', 'website_url' => 'https://www.lunduniversity.lu.se/', 'description' => 'One of Scandinavia\'s largest and oldest institutions of higher education.'],
            ['name_en' => 'Uppsala University', 'name_ar' => 'جامعة أوبسالا', 'country_name' => 'Sweden', 'city' => 'Uppsala', 'type' => 'public', 'website_url' => 'https://www.uu.se/en/', 'description' => 'The oldest university in Scandinavia and the Nordic countries.'],
            ['name_en' => 'Karolinska Institute', 'name_ar' => 'معهد كارولينسكا', 'country_name' => 'Sweden', 'city' => 'Solna', 'type' => 'public', 'website_url' => 'https://ki.se/en/', 'description' => 'One of the world\'s leading medical universities.'],
            ['name_en' => 'Stockholm University', 'name_ar' => 'جامعة ستوكهولم', 'country_name' => 'Sweden', 'city' => 'Stockholm', 'type' => 'public', 'website_url' => 'https://www.su.se/english/', 'description' => 'One of Scandinavia\'s largest universities with excellence in research.'],
            
            // Norway
            ['name_en' => 'University of Oslo', 'name_ar' => 'جامعة أوسلو', 'country_name' => 'Norway', 'city' => 'Oslo', 'type' => 'public', 'website_url' => 'https://www.uio.no/english/', 'description' => 'Norway\'s oldest and largest university with excellence in research.'],
            
            // Finland
            ['name_en' => 'University of Helsinki', 'name_ar' => 'جامعة هلسنكي', 'country_name' => 'Finland', 'city' => 'Helsinki', 'type' => 'public', 'website_url' => 'https://www.helsinki.fi/en/', 'description' => 'Finland\'s oldest and largest university with excellence in research.'],
            ['name_en' => 'Aalto University', 'name_ar' => 'جامعة آلتو', 'country_name' => 'Finland', 'city' => 'Espoo', 'type' => 'public', 'website_url' => 'https://www.aalto.fi/en/', 'description' => 'Finland\'s leading university in technology, business, and arts.'],
            ['name_en' => 'University of Turku', 'name_ar' => 'جامعة توركو', 'country_name' => 'Finland', 'city' => 'Turku', 'type' => 'public', 'website_url' => 'https://www.utu.fi/en/', 'description' => 'One of Finland\'s leading research universities.'],
            
            // Austria
            ['name_en' => 'University of Vienna', 'name_ar' => 'جامعة فيينا', 'country_name' => 'Austria', 'city' => 'Vienna', 'type' => 'public', 'website_url' => 'https://www.univie.ac.at/en/', 'description' => 'Austria\'s oldest and largest university with excellence in research.'],
            ['name_en' => 'Vienna University of Technology (TU Wien)', 'name_ar' => 'جامعة فيينا التقنية', 'country_name' => 'Austria', 'city' => 'Vienna', 'type' => 'public', 'website_url' => 'https://www.tuwien.at/en/', 'description' => 'Austria\'s leading engineering and technology university.'],
            ['name_en' => 'Medical University of Vienna', 'name_ar' => 'الجامعة الطبية في فيينا', 'country_name' => 'Austria', 'city' => 'Vienna', 'type' => 'public', 'website_url' => 'https://www.meduniwien.ac.at/web/', 'description' => 'One of Europe\'s leading medical universities.'],
            
            // Italy
            ['name_en' => 'University of Bologna', 'name_ar' => 'جامعة بولونيا', 'country_name' => 'Italy', 'city' => 'Bologna', 'type' => 'public', 'website_url' => 'https://www.unibo.it/en', 'description' => 'The oldest university in the Western world and one of Italy\'s most prestigious.'],
            ['name_en' => 'Sapienza University of Rome', 'name_ar' => 'جامعة روما سابينزا', 'country_name' => 'Italy', 'city' => 'Rome', 'type' => 'public', 'website_url' => 'https://www.uniroma1.it/en/pagina-strutturale/home', 'description' => 'One of Europe\'s largest universities with a long history of academic excellence.'],
            ['name_en' => 'Polytechnic University of Milan', 'name_ar' => 'الجامعة المتعددة التقنيات ميلانو', 'country_name' => 'Italy', 'city' => 'Milan', 'type' => 'public', 'website_url' => 'https://www.polimi.it/en', 'description' => 'Italy\'s leading engineering and architecture university.'],
            
            // Spain
            ['name_en' => 'University of Barcelona', 'name_ar' => 'جامعة برشلونة', 'country_name' => 'Spain', 'city' => 'Barcelona', 'type' => 'public', 'website_url' => 'https://www.ub.edu/web/ub/en/', 'description' => 'One of Spain\'s leading universities with excellence in research.'],
            ['name_en' => 'University of Madrid (Complutense)', 'name_ar' => 'جامعة مدريد (كومبلوتنسي)', 'country_name' => 'Spain', 'city' => 'Madrid', 'type' => 'public', 'website_url' => 'https://www.ucm.es/en', 'description' => 'One of Spain\'s oldest and most prestigious universities.'],
            ['name_en' => 'Technical University of Madrid', 'name_ar' => 'الجامعة التقنية مدريد', 'country_name' => 'Spain', 'city' => 'Madrid', 'type' => 'public', 'website_url' => 'https://www.upm.es/internacional', 'description' => 'Spain\'s leading engineering and technology university.'],
            
            // Poland
            ['name_en' => 'Jagiellonian University', 'name_ar' => 'جامعة ياجيلونيا', 'country_name' => 'Poland', 'city' => 'Krakow', 'type' => 'public', 'website_url' => 'https://en.uj.edu.pl/en', 'description' => 'Poland\'s oldest university and one of the oldest in Central Europe.'],
            ['name_en' => 'University of Warsaw', 'name_ar' => 'جامعة وارسو', 'country_name' => 'Poland', 'city' => 'Warsaw', 'type' => 'public', 'website_url' => 'https://en.uw.edu.pl/', 'description' => 'Poland\'s largest university with excellence in research.'],
            ['name_en' => 'Warsaw University of Technology', 'name_ar' => 'جامعة وارسو للتكنولوجيا', 'country_name' => 'Poland', 'city' => 'Warsaw', 'type' => 'public', 'website_url' => 'https://www.pw.edu.pl/en/', 'description' => 'Poland\'s leading engineering and technology university.'],
            
            // Czech Republic
            ['name_en' => 'Charles University', 'name_ar' => 'جامعة تشارلز', 'country_name' => 'Czech Republic', 'city' => 'Prague', 'type' => 'public', 'website_url' => 'https://www.cuni.cz/UKEN-1.html', 'description' => 'The oldest university in Central Europe and one of the most prestigious.'],
            ['name_en' => 'Czech Technical University in Prague', 'name_ar' => 'الجامعة التقنية التشيكية في براغ', 'country_name' => 'Czech Republic', 'city' => 'Prague', 'type' => 'public', 'website_url' => 'https://www.cvut.cz/en', 'description' => 'The Czech Republic\'s leading engineering and technology university.'],
            ['name_en' => 'Masaryk University', 'name_ar' => 'جامعة ماساريك', 'country_name' => 'Czech Republic', 'city' => 'Brno', 'type' => 'public', 'website_url' => 'https://www.muni.cz/en', 'description' => 'One of the Czech Republic\'s leading research universities.'],
            
            // United States
            ['name_en' => 'Harvard University', 'name_ar' => 'جامعة هارفارد', 'country_name' => 'United States', 'city' => 'Cambridge', 'type' => 'private', 'website_url' => 'https://www.harvard.edu/', 'description' => 'One of the world\'s most prestigious universities and a member of the Ivy League.'],
            ['name_en' => 'Stanford University', 'name_ar' => 'جامعة ستانفورد', 'country_name' => 'United States', 'city' => 'Stanford', 'type' => 'private', 'website_url' => 'https://www.stanford.edu/', 'description' => 'World-leading research university with excellence in technology and innovation.'],
            ['name_en' => 'Massachusetts Institute of Technology (MIT)', 'name_ar' => 'معهد ماساتشوستس للتكنولوجيا', 'country_name' => 'United States', 'city' => 'Cambridge', 'type' => 'private', 'website_url' => 'https://www.mit.edu/', 'description' => 'The world\'s leading university in science, engineering, and technology.'],
            ['name_en' => 'Yale University', 'name_ar' => 'جامعة ييل', 'country_name' => 'United States', 'city' => 'New Haven', 'type' => 'private', 'website_url' => 'https://www.yale.edu/', 'description' => 'Ivy League university with excellence in research and education.'],
            ['name_en' => 'Princeton University', 'name_ar' => 'جامعة برينستون', 'country_name' => 'United States', 'city' => 'Princeton', 'type' => 'private', 'website_url' => 'https://www.princeton.edu/', 'description' => 'Ivy League university with excellence in undergraduate and graduate education.'],
            
            // Canada
            ['name_en' => 'University of Toronto', 'name_ar' => 'جامعة تورنتو', 'country_name' => 'Canada', 'city' => 'Toronto', 'type' => 'public', 'website_url' => 'https://www.utoronto.ca/', 'description' => 'Canada\'s leading research university and one of the world\'s top universities.'],
            ['name_en' => 'McGill University', 'name_ar' => 'جامعة مكغيل', 'country_name' => 'Canada', 'city' => 'Montreal', 'type' => 'public', 'website_url' => 'https://www.mcgill.ca/', 'description' => 'One of Canada\'s most prestigious universities with excellence in research.'],
            ['name_en' => 'University of British Columbia', 'name_ar' => 'جامعة كولومبيا البريطانية', 'country_name' => 'Canada', 'city' => 'Vancouver', 'type' => 'public', 'website_url' => 'https://www.ubc.ca/', 'description' => 'One of Canada\'s top research universities with global reputation.'],
            ['name_en' => 'University of Waterloo', 'name_ar' => 'جامعة واترلو', 'country_name' => 'Canada', 'city' => 'Waterloo', 'type' => 'public', 'website_url' => 'https://uwaterloo.ca/', 'description' => 'Canada\'s leading university in computer science and engineering.'],
            
            // Australia
            ['name_en' => 'University of Melbourne', 'name_ar' => 'جامعة ملبورن', 'country_name' => 'Australia', 'city' => 'Melbourne', 'type' => 'public', 'website_url' => 'https://www.unimelb.edu.au/', 'description' => 'Australia\'s leading research university with excellence in teaching and research.'],
            ['name_en' => 'University of Sydney', 'name_ar' => 'جامعة سيدني', 'country_name' => 'Australia', 'city' => 'Sydney', 'type' => 'public', 'website_url' => 'https://www.sydney.edu.au/', 'description' => 'Australia\'s oldest university and one of the most prestigious.'],
            ['name_en' => 'Australian National University (ANU)', 'name_ar' => 'الجامعة الوطنية الأسترالية', 'country_name' => 'Australia', 'city' => 'Canberra', 'type' => 'public', 'website_url' => 'https://www.anu.edu.au/', 'description' => 'Australia\'s national university with excellence in research.'],
            ['name_en' => 'University of Queensland', 'name_ar' => 'جامعة كوينزلاند', 'country_name' => 'Australia', 'city' => 'Brisbane', 'type' => 'public', 'website_url' => 'https://www.uq.edu.au/', 'description' => 'One of Australia\'s leading research universities.'],
            
            // Japan
            ['name_en' => 'University of Tokyo', 'name_ar' => 'جامعة طوكيو', 'country_name' => 'Japan', 'city' => 'Tokyo', 'type' => 'public', 'website_url' => 'https://www.u-tokyo.ac.jp/en/', 'description' => 'Japan\'s most prestigious university and one of Asia\'s top universities.'],
            ['name_en' => 'Kyoto University', 'name_ar' => 'جامعة كيوتو', 'country_name' => 'Japan', 'city' => 'Kyoto', 'type' => 'public', 'website_url' => 'https://www.kyoto-u.ac.jp/en', 'description' => 'One of Japan\'s most prestigious universities with excellence in research.'],
            ['name_en' => 'Tokyo Institute of Technology', 'name_ar' => 'معهد طوكيو للتكنولوجيا', 'country_name' => 'Japan', 'city' => 'Tokyo', 'type' => 'public', 'website_url' => 'https://www.titech.ac.jp/english/', 'description' => 'Japan\'s leading university in science and technology.'],
            ['name_en' => 'Osaka University', 'name_ar' => 'جامعة أوساكا', 'country_name' => 'Japan', 'city' => 'Osaka', 'type' => 'public', 'website_url' => 'https://www.osaka-u.ac.jp/en/', 'description' => 'One of Japan\'s leading universities with excellence in research.'],
            
            // South Korea
            ['name_en' => 'Seoul National University', 'name_ar' => 'جامعة سول الوطنية', 'country_name' => 'South Korea', 'city' => 'Seoul', 'type' => 'public', 'website_url' => 'https://en.snu.ac.kr/', 'description' => 'South Korea\'s most prestigious university and one of Asia\'s top universities.'],
            ['name_en' => 'Korea Advanced Institute of Science and Technology (KAIST)', 'name_ar' => 'المعهد الكوري المتقدم للعلوم والتكنولوجيا', 'country_name' => 'South Korea', 'city' => 'Daejeon', 'type' => 'public', 'website_url' => 'https://www.kaist.ac.kr/en/', 'description' => 'South Korea\'s leading university in science and technology.'],
            ['name_en' => 'Yonsei University', 'name_ar' => 'جامعة يونسي', 'country_name' => 'South Korea', 'city' => 'Seoul', 'type' => 'private', 'website_url' => 'https://www.yonsei.ac.kr/en/', 'description' => 'One of South Korea\'s most prestigious private universities.'],
            ['name_en' => 'Korea University', 'name_ar' => 'جامعة كوريا', 'country_name' => 'South Korea', 'city' => 'Seoul', 'type' => 'private', 'website_url' => 'https://www.korea.edu/eng/', 'description' => 'One of South Korea\'s leading private universities.'],
            
            // China
            ['name_en' => 'Peking University', 'name_ar' => 'جامعة بكين', 'country_name' => 'China', 'city' => 'Beijing', 'type' => 'public', 'website_url' => 'https://english.pku.edu.cn/', 'description' => 'China\'s most prestigious university and one of the world\'s top universities.'],
            ['name_en' => 'Tsinghua University', 'name_ar' => 'جامعة تسينغهوا', 'country_name' => 'China', 'city' => 'Beijing', 'type' => 'public', 'website_url' => 'https://www.tsinghua.edu.cn/en/', 'description' => 'China\'s leading university in science, engineering, and technology.'],
            ['name_en' => 'Fudan University', 'name_ar' => 'جامعة فودان', 'country_name' => 'China', 'city' => 'Shanghai', 'type' => 'public', 'website_url' => 'https://www.fudan.edu.cn/en/', 'description' => 'One of China\'s most prestigious universities with excellence in research.'],
            ['name_en' => 'Shanghai Jiao Tong University', 'name_ar' => 'جامعة شانغهاي جياو تونغ', 'country_name' => 'China', 'city' => 'Shanghai', 'type' => 'public', 'website_url' => 'https://en.sjtu.edu.cn/', 'description' => 'One of China\'s leading universities with excellence in engineering.'],
        ];

        foreach ($universities as $universityData) {
            $country = Country::where('name_en', $universityData['country_name'])->first();
            
            if ($country) {
                University::create([
                    'name_en' => $universityData['name_en'],
                    'name_ar' => $universityData['name_ar'],
                    'slug' => \Illuminate\Support\Str::slug($universityData['name_en']),
                    'country_id' => $country->id,
                    'city' => $universityData['city'],
                    'type' => $universityData['type'],
                    'website_url' => $universityData['website_url'],
                    'description' => $universityData['description'],
                    'description_ar' => $universityData['description'],
                    'is_verified' => true,
                    'is_featured' => true,
                    'is_active' => true,
                    'status' => 'published',
                ]);
            }
        }
        
        echo "✅ Universities seeded: " . count($universities) . "\n";
    }
    
    private function seedScholarships()
    {
        echo "Seeding scholarships...\n";
        
        $countries = Country::all()->keyBy('name_en');
        $degrees = Degree::all()->keyBy('name');
        
        $scholarships = [
            [
                'title' => 'Rhodes Scholarship',
                'description' => 'One of the oldest and most prestigious international scholarship programs, enabling outstanding young people from around the world to study at the University of Oxford.',
                'description_ar' => 'أحد أقدم وأكثر برامج المنح الدولية المرموقة، والتي تمكن الشباب المتميزين من جميع أنحاء العالم من الدراسة في جامعة أكسفورد.',
                'provider_name' => 'Rhodes Trust',
                'funding_type' => 'full',
                'country_id' => $this->getCountryId($countries, 'United Kingdom'),
                'degree_id' => $this->getDegreeId($degrees, 'Master'),
                'total_value' => 2000,
                'application_deadline' => '2026-10-15',
                'application_link' => 'https://www.rhodeshouse.ox.ac.uk/scholarships/apply',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published',
            ],
            [
                'title' => 'Gates Cambridge Scholarship',
                'description' => 'Full-cost scholarships for outstanding applicants from outside the UK to pursue a postgraduate degree at the University of Cambridge.',
                'description_ar' => 'منح تغطية التكاليف بالكامل للمتقدمين المتميزين من خارج المملكة المتحدة للحصول على درجة جامعية عليا في جامعة كامبريدج.',
                'provider_name' => 'Bill & Melinda Gates Foundation',
                'funding_type' => 'full',
                'country_id' => $this->getCountryId($countries, 'United Kingdom'),
                'degree_id' => $this->getDegreeId($degrees, 'PhD'),
                'total_value' => 2500,
                'application_deadline' => '2026-12-01',
                'application_link' => 'https://www.gatescambridge.org/apply',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published',
            ],
            [
                'title' => 'Chevening Scholarship',
                'description' => 'UK government\'s global scholarship program, offering future leaders the opportunity to study in the UK.',
                'description_ar' => 'برنامج المنح العالمي للحكومة البريطانية، الذي يقدم للقادة المستقبليين فرصة للدراسة في المملكة المتحدة.',
                'provider_name' => 'UK Foreign, Commonwealth and Development Office',
                'funding_type' => 'full',
                'country_id' => $this->getCountryId($countries, 'United Kingdom'),
                'degree_id' => $this->getDegreeId($degrees, 'Master'),
                'total_value' => 1800,
                'application_deadline' => '2026-11-07',
                'application_link' => 'https://www.chevening.org/scholarships/',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published',
            ],
            [
                'title' => 'Commonwealth Scholarship',
                'description' => 'Scholarships for citizens of Commonwealth countries to study in the UK.',
                'description_ar' => 'منح لمواطني دول الكومنولث للدراسة في المملكة المتحدة.',
                'provider_name' => 'Commonwealth Scholarship Commission',
                'funding_type' => 'full',
                'country_id' => $this->getCountryId($countries, 'United Kingdom'),
                'degree_id' => $this->getDegreeId($degrees, 'Master'),
                'total_value' => 1500,
                'application_deadline' => '2026-12-15',
                'application_link' => 'https://cscuk.fcdo.gov.uk/scholarships/',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published',
            ],
            [
                'title' => 'Fulbright Program (USA)',
                'description' => 'U.S. government scholarship program for international students to study in the United States.',
                'description_ar' => 'برنامج المنح الحكومي الأمريكي للطلاب الدوليين للدراسة في الولايات المتحدة.',
                'provider_name' => 'U.S. Department of State',
                'funding_type' => 'full',
                'country_id' => $this->getCountryId($countries, 'United States'),
                'degree_id' => $this->getDegreeId($degrees, 'Master'),
                'total_value' => 2200,
                'application_deadline' => '2026-10-15',
                'application_link' => 'https://foreign.fulbrightonline.org/',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published',
            ],
        ];
        
        foreach ($scholarships as $scholarshipData) {
            Scholarship::create($scholarshipData);
        }
        
        echo "✅ Scholarships seeded: " . count($scholarships) . "\n";
    }
    
    private function getCountryId($countries, $countryName)
    {
        return isset($countries[$countryName]) ? $countries[$countryName]->id : null;
    }
    
    private function getDegreeId($degrees, $degreeName)
    {
        $degreeName = strtolower(trim($degreeName));
        
        // Try to find exact match first
        foreach ($degrees as $degree) {
            if (strtolower($degree->name) === $degreeName) {
                return $degree->id;
            }
        }
        
        // Try partial match
        foreach ($degrees as $degree) {
            if (strpos(strtolower($degree->name), $degreeName) !== false) {
                return $degree->id;
            }
        }
        
        // Default to Master's degree if not found
        $masterDegree = $degrees->where('name', 'Master')->first();
        return $masterDegree ? $masterDegree->id : 1;
    }
    
    private function generateSlug($title)
    {
        return \Illuminate\Support\Str::slug($title);
    }
}
