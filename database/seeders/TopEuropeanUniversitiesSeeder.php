<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\Country;
use Illuminate\Support\Str;

class TopEuropeanUniversitiesSeeder extends Seeder
{
    public function run(): void
    {
        $universities = [
            // 🇩🇪 Germany
            ['name_en' => 'Ludwig Maximilian University Munich (LMU)', 'name_ar' => 'جامعة لودفيغ ماكسيميليان ميونخ', 'country_name' => 'Germany', 'city' => 'Munich', 'type' => 'Public', 'tuition_in_state' => '150', 'tuition_out_state' => '150', 'website_url' => 'https://www.lmu.de', 'description' => 'Leading German university with excellence in medicine, law, business, and sciences.'],
            ['name_en' => 'Technical University of Munich (TUM)', 'name_ar' => 'جامعة ميونخ التقنية', 'country_name' => 'Germany', 'city' => 'Munich', 'type' => 'Public', 'tuition_in_state' => '150', 'tuition_out_state' => '150', 'website_url' => 'https://www.tum.de', 'description' => 'Germany\'s top-ranked university for engineering and technology.'],
            ['name_en' => 'Heidelberg University', 'name_ar' => 'جامعة هايدلبرغ', 'country_name' => 'Germany', 'city' => 'Heidelberg', 'type' => 'Public', 'tuition_in_state' => '160', 'tuition_out_state' => '160', 'website_url' => 'https://www.uni-heidelberg.de', 'description' => 'Germany\'s oldest university with excellence in medicine and sciences.'],
            ['name_en' => 'Humboldt University of Berlin (HU Berlin)', 'name_ar' => 'جامعة هومبولت برلين', 'country_name' => 'Germany', 'city' => 'Berlin', 'type' => 'Public', 'tuition_in_state' => '310', 'tuition_out_state' => '310', 'website_url' => 'https://www.hu-berlin.de', 'description' => 'Premier university for humanities and social sciences in Berlin.'],
            ['name_en' => 'Free University of Berlin (FU Berlin)', 'name_ar' => 'جامعة برلين الحرة', 'country_name' => 'Germany', 'city' => 'Berlin', 'type' => 'Public', 'tuition_in_state' => '310', 'tuition_out_state' => '310', 'website_url' => 'https://www.fu-berlin.de', 'description' => 'Leading research university with strong international focus.'],
            ['name_en' => 'RWTH Aachen University', 'name_ar' => 'جامعة RWTH آخن', 'country_name' => 'Germany', 'city' => 'Aachen', 'type' => 'Public', 'tuition_in_state' => '264', 'tuition_out_state' => '264', 'website_url' => 'https://www.rwth-aachen.de', 'description' => 'Top technical university with excellence in engineering.'],
            ['name_en' => 'Karlsruhe Institute of Technology (KIT)', 'name_ar' => 'معهد كارلسروه للتكنولوجيا', 'country_name' => 'Germany', 'city' => 'Karlsruhe', 'type' => 'Public', 'tuition_in_state' => '155', 'tuition_out_state' => '155', 'website_url' => 'https://www.kit.edu', 'description' => 'Leading research university for engineering and natural sciences.'],
            ['name_en' => 'Technical University of Dresden (TU Dresden)', 'name_ar' => 'جامعة دريسدن التقنية', 'country_name' => 'Germany', 'city' => 'Dresden', 'type' => 'Public', 'tuition_in_state' => '258', 'tuition_out_state' => '258', 'website_url' => 'https://tu-dresden.de', 'description' => 'Excellence university with strong engineering and sciences programs.'],
            ['name_en' => 'University of Hamburg', 'name_ar' => 'جامعة هامبورغ', 'country_name' => 'Germany', 'city' => 'Hamburg', 'type' => 'Public', 'tuition_in_state' => '340', 'tuition_out_state' => '340', 'website_url' => 'https://www.uni-hamburg.de', 'description' => 'Major research university in northern Germany.'],
            ['name_en' => 'Goethe University Frankfurt', 'name_ar' => 'جامعة غوته فرانكفورت', 'country_name' => 'Germany', 'city' => 'Frankfurt', 'type' => 'Public', 'tuition_in_state' => '312', 'tuition_out_state' => '312', 'website_url' => 'https://www.goethe-university-frankfurt.de', 'description' => 'Leading university in business, finance, and social sciences.'],
            ['name_en' => 'University of Mannheim', 'name_ar' => 'جامعة مانهايم', 'country_name' => 'Germany', 'city' => 'Mannheim', 'type' => 'Public', 'tuition_in_state' => '200', 'tuition_out_state' => '200', 'website_url' => 'https://www.uni-mannheim.de', 'description' => 'Top-ranked business school and social sciences university.'],
            ['name_en' => 'University of Cologne (Uni Köln)', 'name_ar' => 'جامعة كولونيا', 'country_name' => 'Germany', 'city' => 'Cologne', 'type' => 'Public', 'tuition_in_state' => '270', 'tuition_out_state' => '270', 'website_url' => 'https://www.uni-koeln.de', 'description' => 'Large comprehensive university with strong business programs.'],
            ['name_en' => 'University of Freiburg', 'name_ar' => 'جامعة فرايبورغ', 'country_name' => 'Germany', 'city' => 'Freiburg', 'type' => 'Public', 'tuition_in_state' => '160', 'tuition_out_state' => '160', 'website_url' => 'https://www.uni-freiburg.de', 'description' => 'Environmental sciences and sustainable development excellence.'],
            ['name_en' => 'University of Göttingen (Georg-August)', 'name_ar' => 'جامعة غوتينغن', 'country_name' => 'Germany', 'city' => 'Göttingen', 'type' => 'Public', 'tuition_in_state' => '250', 'tuition_out_state' => '250', 'website_url' => 'https://www.uni-goettingen.de', 'description' => 'Historic university with excellence in natural sciences.'],
            ['name_en' => 'TU Berlin (Technical University of Berlin)', 'name_ar' => 'الجامعة التقنية برلين', 'country_name' => 'Germany', 'city' => 'Berlin', 'type' => 'Public', 'tuition_in_state' => '310', 'tuition_out_state' => '310', 'website_url' => 'https://www.tu.berlin', 'description' => 'Leading technical university in Germany\'s capital.'],
            ['name_en' => 'University of Stuttgart', 'name_ar' => 'جامعة شتوتغارت', 'country_name' => 'Germany', 'city' => 'Stuttgart', 'type' => 'Public', 'tuition_in_state' => '200', 'tuition_out_state' => '200', 'website_url' => 'https://www.uni-stuttgart.de', 'description' => 'Excellence in automotive and aerospace engineering.'],
            ['name_en' => 'University of Bonn', 'name_ar' => 'جامعة بون', 'country_name' => 'Germany', 'city' => 'Bonn', 'type' => 'Public', 'tuition_in_state' => '300', 'tuition_out_state' => '300', 'website_url' => 'https://www.uni-bonn.de', 'description' => 'Research university with strong mathematics and economics.'],
            ['name_en' => 'University of Münster', 'name_ar' => 'جامعة مونستر', 'country_name' => 'Germany', 'city' => 'Münster', 'type' => 'Public', 'tuition_in_state' => '310', 'tuition_out_state' => '310', 'website_url' => 'https://www.uni-muenster.de', 'description' => 'Large university with excellence in chemistry and medicine.'],
            ['name_en' => 'Leibniz University Hannover', 'name_ar' => 'جامعة لايبنتز هانوفر', 'country_name' => 'Germany', 'city' => 'Hannover', 'type' => 'Public', 'tuition_in_state' => '160', 'tuition_out_state' => '160', 'website_url' => 'https://www.uni-hannover.de', 'description' => 'Strong engineering and natural sciences programs.'],
            ['name_en' => 'University of Erlangen-Nuremberg (FAU)', 'name_ar' => 'جامعة إرلنغن نورمبرغ', 'country_name' => 'Germany', 'city' => 'Erlangen', 'type' => 'Public', 'tuition_in_state' => '130', 'tuition_out_state' => '130', 'website_url' => 'https://www.fau.de', 'description' => 'Leading university in medical sciences and engineering.'],

            // 🇫🇷 France
            ['name_en' => 'École Polytechnique (X)', 'name_ar' => 'المدرسة المتعددة التقنيات', 'country_name' => 'France', 'city' => 'Palaiseau', 'type' => 'Public', 'tuition_in_state' => '15000', 'tuition_out_state' => '20000', 'website_url' => 'https://www.polytechnique.edu', 'description' => 'France\'s premier engineering school with military tradition.'],
            ['name_en' => 'Sciences Po Paris', 'name_ar' => 'معهد الدراسات السياسية باريس', 'country_name' => 'France', 'city' => 'Paris', 'type' => 'Public', 'tuition_in_state' => '400', 'tuition_out_state' => '18600', 'website_url' => 'https://www.sciencespo.fr', 'description' => 'Leading institution for political science and international relations.'],
            ['name_en' => 'HEC Paris', 'name_ar' => 'HEC باريس', 'country_name' => 'France', 'city' => 'Jouy-en-Josas', 'type' => 'Private', 'tuition_in_state' => '16200', 'tuition_out_state' => '46200', 'website_url' => 'https://www.hec.edu', 'description' => 'Europe\'s top business school for MBA and management.'],
            ['name_en' => 'Sorbonne University', 'name_ar' => 'جامعة السوربون', 'country_name' => 'France', 'city' => 'Paris', 'type' => 'Public', 'tuition_in_state' => '170', 'tuition_out_state' => '2770', 'website_url' => 'https://www.sorbonne-universite.fr', 'description' => 'Historic university with excellence in humanities and sciences.'],
            ['name_en' => 'Paris-Saclay University', 'name_ar' => 'جامعة باريس ساكلاي', 'country_name' => 'France', 'city' => 'Saclay', 'type' => 'Public', 'tuition_in_state' => '170', 'tuition_out_state' => '2770', 'website_url' => 'https://www.universite-paris-saclay.fr', 'description' => 'Major research university focusing on sciences and technology.'],
            ['name_en' => 'INSEAD', 'name_ar' => 'INSEAD', 'country_name' => 'France', 'city' => 'Fontainebleau', 'type' => 'Private', 'tuition_in_state' => '89000', 'tuition_out_state' => '89000', 'website_url' => 'https://www.insead.edu', 'description' => 'World\'s leading business school for MBA programs.'],
            ['name_en' => 'École Normale Supérieure (ENS Paris)', 'name_ar' => 'المدرسة العليا للأساتذة باريس', 'country_name' => 'France', 'city' => 'Paris', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.ens.psl.eu', 'description' => 'Elite grande école for sciences and humanities.'],
            ['name_en' => 'CentraleSupélec', 'name_ar' => 'سنترال سوبليك', 'country_name' => 'France', 'city' => 'Gif-sur-Yvette', 'type' => 'Public', 'tuition_in_state' => '3000', 'tuition_out_state' => '12000', 'website_url' => 'https://www.centralesupelec.fr', 'description' => 'Top engineering school with focus on energy and computing.'],
            ['name_en' => 'ESSEC Business School', 'name_ar' => 'كلية ESSEC للأعمال', 'country_name' => 'France', 'city' => 'Cergy-Pontoise', 'type' => 'Private', 'tuition_in_state' => '15000', 'tuition_out_state' => '30000', 'website_url' => 'https://www.essec.edu', 'description' => 'Leading business school with luxury brand management.'],
            ['name_en' => 'Université Paris Cité', 'name_ar' => 'جامعة باريس سيتيه', 'country_name' => 'France', 'city' => 'Paris', 'type' => 'Public', 'tuition_in_state' => '170', 'tuition_out_state' => '2770', 'website_url' => 'https://u-paris.fr', 'description' => 'Comprehensive university with health sciences and humanities.'],

            // 🇳🇱 Netherlands
            ['name_en' => 'Delft University of Technology (TU Delft)', 'name_ar' => 'جامعة دلفت للتكنولوجيا', 'country_name' => 'Netherlands', 'city' => 'Delft', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '18000', 'website_url' => 'https://www.tudelft.nl', 'description' => 'Netherlands\' top technical university with engineering excellence.'],
            ['name_en' => 'University of Amsterdam (UvA)', 'name_ar' => 'جامعة أمستردام', 'country_name' => 'Netherlands', 'city' => 'Amsterdam', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '18000', 'website_url' => 'https://www.uva.nl', 'description' => 'Comprehensive university with strong social sciences and medicine.'],
            ['name_en' => 'Leiden University', 'name_ar' => 'جامعة لايدن', 'country_name' => 'Netherlands', 'city' => 'Leiden', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '18000', 'website_url' => 'https://www.universiteitleiden.nl', 'description' => 'Netherlands\' oldest university with law and humanities excellence.'],
            ['name_en' => 'Erasmus University Rotterdam', 'name_ar' => 'جامعة إيراسموس روتردام', 'country_name' => 'Netherlands', 'city' => 'Rotterdam', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '15000', 'website_url' => 'https://www.eur.nl', 'description' => 'Leading business school and medical research center.'],
            ['name_en' => 'Utrecht University', 'name_ar' => 'جامعة أوتريخت', 'country_name' => 'Netherlands', 'city' => 'Utrecht', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '16000', 'website_url' => 'https://www.uu.nl', 'description' => 'Comprehensive university with veterinary medicine excellence.'],
            ['name_en' => 'Wageningen University & Research', 'name_ar' => 'جامعة فاخينينجن والأبحاث', 'country_name' => 'Netherlands', 'city' => 'Wageningen', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '18000', 'website_url' => 'https://www.wur.nl', 'description' => 'World\'s #1 university for agriculture and food sciences.'],
            ['name_en' => 'Eindhoven University of Technology (TU/e)', 'name_ar' => 'جامعة آيندهوفن للتكنولوجيا', 'country_name' => 'Netherlands', 'city' => 'Eindhoven', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '17000', 'website_url' => 'https://www.tue.nl', 'description' => 'Technical university with strong industry partnerships.'],
            ['name_en' => 'Radboud University', 'name_ar' => 'جامعة رادبود', 'country_name' => 'Netherlands', 'city' => 'Nijmegen', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '15000', 'website_url' => 'https://www.ru.nl', 'description' => 'Research university with medical sciences excellence.'],
            ['name_en' => 'University of Groningen', 'name_ar' => 'جامعة خرونينغن', 'country_name' => 'Netherlands', 'city' => 'Groningen', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '17000', 'website_url' => 'https://www.rug.nl', 'description' => 'Research university with strong energy and sustainability focus.'],
            ['name_en' => 'Maastricht University', 'name_ar' => 'جامعة ماستريخت', 'country_name' => 'Netherlands', 'city' => 'Maastricht', 'type' => 'Public', 'tuition_in_state' => '2314', 'tuition_out_state' => '16000', 'website_url' => 'https://www.maastrichtuniversity.nl', 'description' => 'Innovative university with problem-based learning approach.'],

            // 🇬🇧 United Kingdom
            ['name_en' => 'University of Oxford', 'name_ar' => 'جامعة أكسفورد', 'country_name' => 'United Kingdom', 'city' => 'Oxford', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '39000', 'website_url' => 'https://www.ox.ac.uk', 'description' => 'World\'s oldest English-speaking university with academic excellence.'],
            ['name_en' => 'University of Cambridge', 'name_ar' => 'جامعة كامبريدج', 'country_name' => 'United Kingdom', 'city' => 'Cambridge', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '58000', 'website_url' => 'https://www.cam.ac.uk', 'description' => 'Premier research university with sciences and humanities excellence.'],
            ['name_en' => 'Imperial College London', 'name_ar' => 'كلية إمبريال لندن', 'country_name' => 'United Kingdom', 'city' => 'London', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '43000', 'website_url' => 'https://www.imperial.ac.uk', 'description' => 'Science, engineering, medicine, and business excellence.'],
            ['name_en' => 'University College London (UCL)', 'name_ar' => 'كلية لندن الجامعية', 'country_name' => 'United Kingdom', 'city' => 'London', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '35000', 'website_url' => 'https://www.ucl.ac.uk', 'description' => 'Leading multidisciplinary university with research excellence.'],
            ['name_en' => 'London School of Economics (LSE)', 'name_ar' => 'كلية لندن للاقتصاد', 'country_name' => 'United Kingdom', 'city' => 'London', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '27000', 'website_url' => 'https://www.lse.ac.uk', 'description' => 'World\'s leading social science university.'],
            ['name_en' => 'University of Edinburgh', 'name_ar' => 'جامعة إدنبرة', 'country_name' => 'United Kingdom', 'city' => 'Edinburgh', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '35000', 'website_url' => 'https://www.ed.ac.uk', 'description' => 'Scotland\'s premier university with research excellence.'],
            ['name_en' => 'King\'s College London (KCL)', 'name_ar' => 'كلية كينغز لندن', 'country_name' => 'United Kingdom', 'city' => 'London', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '32000', 'website_url' => 'https://www.kcl.ac.uk', 'description' => 'Leading university with medicine and humanities excellence.'],
            ['name_en' => 'University of Manchester', 'name_ar' => 'جامعة مانشستر', 'country_name' => 'United Kingdom', 'city' => 'Manchester', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '32000', 'website_url' => 'https://www.manchester.ac.uk', 'description' => 'Large research university with comprehensive programs.'],
            ['name_en' => 'University of Bristol', 'name_ar' => 'جامعة بريستول', 'country_name' => 'United Kingdom', 'city' => 'Bristol', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '34000', 'website_url' => 'https://www.bristol.ac.uk', 'description' => 'Research-intensive university with engineering excellence.'],
            ['name_en' => 'University of Warwick', 'name_ar' => 'جامعة وارويك', 'country_name' => 'United Kingdom', 'city' => 'Coventry', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '28000', 'website_url' => 'https://www.warwick.ac.uk', 'description' => 'Leading business school and research university.'],
            ['name_en' => 'University of Birmingham', 'name_ar' => 'جامعة برمنغهام', 'country_name' => 'United Kingdom', 'city' => 'Birmingham', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '32000', 'website_url' => 'https://www.birmingham.ac.uk', 'description' => 'Research university with medical and engineering excellence.'],
            ['name_en' => 'University of Leeds', 'name_ar' => 'جامعة ليدز', 'country_name' => 'United Kingdom', 'city' => 'Leeds', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '27000', 'website_url' => 'https://www.leeds.ac.uk', 'description' => 'Large research university with comprehensive programs.'],
            ['name_en' => 'University of Sheffield', 'name_ar' => 'جامعة شيفيلد', 'country_name' => 'United Kingdom', 'city' => 'Sheffield', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '27000', 'website_url' => 'https://www.sheffield.ac.uk', 'description' => 'Research university with engineering and medical excellence.'],
            ['name_en' => 'University of Nottingham', 'name_ar' => 'جامعة نوتنغهام', 'country_name' => 'United Kingdom', 'city' => 'Nottingham', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '28000', 'website_url' => 'https://www.nottingham.ac.uk', 'description' => 'Research university with comprehensive programs and global reach.'],
            ['name_en' => 'University of Glasgow', 'name_ar' => 'جامعة غلاسكو', 'country_name' => 'United Kingdom', 'city' => 'Glasgow', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '30000', 'website_url' => 'https://www.gla.ac.uk', 'description' => 'Scotland\'s largest university with research excellence.'],
            ['name_en' => 'Durham University', 'name_ar' => 'جامعة دورهام', 'country_name' => 'United Kingdom', 'city' => 'Durham', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '27000', 'website_url' => 'https://www.durham.ac.uk', 'description' => 'Collegiate university with humanities and sciences excellence.'],
            ['name_en' => 'University of Bath', 'name_ar' => 'جامعة باث', 'country_name' => 'United Kingdom', 'city' => 'Bath', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '26000', 'website_url' => 'https://www.bath.ac.uk', 'description' => 'Research university with engineering and management excellence.'],
            ['name_en' => 'University of St Andrews', 'name_ar' => 'جامعة سانت أندروز', 'country_name' => 'United Kingdom', 'city' => 'St Andrews', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '35000', 'website_url' => 'https://www.st-andrews.ac.uk', 'description' => 'Scotland\'s oldest university with academic excellence.'],
            ['name_en' => 'University of Exeter', 'name_ar' => 'جامعة إكستر', 'country_name' => 'United Kingdom', 'city' => 'Exeter', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '26000', 'website_url' => 'https://www.exeter.ac.uk', 'description' => 'Research university with environmental sciences excellence.'],
            ['name_en' => 'Cardiff University', 'name_ar' => 'جامعة كارديف', 'country_name' => 'United Kingdom', 'city' => 'Cardiff', 'type' => 'Public', 'tuition_in_state' => '9250', 'tuition_out_state' => '26000', 'website_url' => 'https://www.cardiff.ac.uk', 'description' => 'Leading Welsh university with research excellence.'],

            // 🇨🇭 Switzerland
            ['name_en' => 'EPFL (École Polytechnique Fédérale de Lausanne)', 'name_ar' => 'المدرسة المتعددة التقنيات الفيدرالية في لوزان', 'country_name' => 'Switzerland', 'city' => 'Lausanne', 'type' => 'Public', 'tuition_in_state' => '730', 'tuition_out_state' => '730', 'website_url' => 'https://www.epfl.ch', 'description' => 'Switzerland\'s second federal technical university with innovation focus.'],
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
        
        echo "✅ Top European Universities seeded: " . count($universities) . "\n";
    }
}
