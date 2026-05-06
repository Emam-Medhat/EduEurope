<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\Country;
use Illuminate\Support\Str;

class GlobalUniversitiesSeeder extends Seeder
{
    public function run(): void
    {
        $universities = [
            // 🇳🇴 Norway
            ['name_en' => 'University of Oslo (UiO)', 'name_ar' => 'جامعة أوسلو', 'country_name' => 'Norway', 'city' => 'Oslo', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.uio.no', 'description' => 'Norway\'s oldest and largest university with comprehensive programs.'],
            ['name_en' => 'Norwegian University of Science & Technology (NTNU)', 'name_ar' => 'الجامعة النرويجية للعلوم والتكنولوجيا', 'country_name' => 'Norway', 'city' => 'Trondheim', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.ntnu.no', 'description' => 'Leading technical university with engineering excellence.'],
            ['name_en' => 'University of Bergen (UiB)', 'name_ar' => 'جامعة برغن', 'country_name' => 'Norway', 'city' => 'Bergen', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.uib.no', 'description' => 'Research university with marine sciences excellence.'],
            ['name_en' => 'Norwegian School of Economics (NHH)', 'name_ar' => 'المدرسة النرويجية للاقتصاد', 'country_name' => 'Norway', 'city' => 'Bergen', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.nhh.no', 'description' => 'Leading business school in Norway.'],

            // 🇩🇰 Denmark
            ['name_en' => 'University of Copenhagen (UCPH)', 'name_ar' => 'جامعة كوبنهاغن', 'country_name' => 'Denmark', 'city' => 'Copenhagen', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '15000', 'website_url' => 'https://www.ku.dk', 'description' => 'Denmark\'s largest research university.'],
            ['name_en' => 'Technical University of Denmark (DTU)', 'name_ar' => 'الجامعة التقنية الدنماركية', 'country_name' => 'Denmark', 'city' => 'Kongens Lyngby', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '16000', 'website_url' => 'https://www.dtu.dk', 'description' => 'Top technical university with engineering excellence.'],
            ['name_en' => 'Aarhus University (AU)', 'name_ar' => 'جامعة آرهوس', 'country_name' => 'Denmark', 'city' => 'Aarhus', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '14000', 'website_url' => 'https://www.au.dk', 'description' => 'Leading research university with comprehensive programs.'],
            ['name_en' => 'Copenhagen Business School (CBS)', 'name_ar' => 'كلية كوبنهاغن للأعمال', 'country_name' => 'Denmark', 'city' => 'Copenhagen', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '14000', 'website_url' => 'https://www.cbs.dk', 'description' => 'Top business school in Scandinavia.'],

            // 🇫🇮 Finland
            ['name_en' => 'University of Helsinki', 'name_ar' => 'جامعة هلسنكي', 'country_name' => 'Finland', 'city' => 'Helsinki', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '18000', 'website_url' => 'https://www.helsinki.fi', 'description' => 'Finland\'s largest and oldest university.'],
            ['name_en' => 'Aalto University', 'name_ar' => 'جامعة ألتو', 'country_name' => 'Finland', 'city' => 'Espoo', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '16000', 'website_url' => 'https://www.aalto.fi', 'description' => 'Leading university for technology, business, and arts.'],
            ['name_en' => 'Tampere University', 'name_ar' => 'جامعة تامبيري', 'country_name' => 'Finland', 'city' => 'Tampere', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '15000', 'website_url' => 'https://www.tuni.fi', 'description' => 'Comprehensive university with technology focus.'],
            ['name_en' => 'LUT University (Lappeenranta)', 'name_ar' => 'جامعة LUT', 'country_name' => 'Finland', 'city' => 'Lappeenranta', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '14000', 'website_url' => 'https://www.lut.fi', 'description' => 'Technical university with energy and business focus.'],

            // 🇦🇹 Austria
            ['name_en' => 'University of Vienna (Universität Wien)', 'name_ar' => 'جامعة فيينا', 'country_name' => 'Austria', 'city' => 'Vienna', 'type' => 'Public', 'tuition_in_state' => '363', 'tuition_out_state' => '726', 'website_url' => 'https://www.univie.ac.at', 'description' => 'Austria\'s oldest university with comprehensive programs.'],
            ['name_en' => 'Vienna University of Technology (TU Wien)', 'name_ar' => 'الجامعة التقنية فيينا', 'country_name' => 'Austria', 'city' => 'Vienna', 'type' => 'Public', 'tuition_in_state' => '363', 'tuition_out_state' => '726', 'website_url' => 'https://www.tuwien.at', 'description' => 'Leading technical university in Austria.'],
            ['name_en' => 'Medical University of Vienna (MedUni Wien)', 'name_ar' => 'الجامعة الطبية فيينا', 'country_name' => 'Austria', 'city' => 'Vienna', 'type' => 'Public', 'tuition_in_state' => '363', 'tuition_out_state' => '726', 'website_url' => 'https://www.meduniwien.ac.at', 'description' => 'Top medical university in Austria.'],
            ['name_en' => 'WU Vienna (University of Economics & Business)', 'name_ar' => 'جامعة فيينا للاقتصاد والأعمال', 'country_name' => 'Austria', 'city' => 'Vienna', 'type' => 'Public', 'tuition_in_state' => '363', 'tuition_out_state' => '726', 'website_url' => 'https://www.wu.ac.at', 'description' => 'Top-ranked business school in Austria.'],
            ['name_en' => 'University of Innsbruck', 'name_ar' => 'جامعة إنسبروك', 'country_name' => 'Austria', 'city' => 'Innsbruck', 'type' => 'Public', 'tuition_in_state' => '363', 'tuition_out_state' => '726', 'website_url' => 'https://www.uibk.ac.at', 'description' => 'Major research university in western Austria.'],

            // 🇧🇪 Belgium
            ['name_en' => 'KU Leuven', 'name_ar' => 'جامعة KU لوفان', 'country_name' => 'Belgium', 'city' => 'Leuven', 'type' => 'Public', 'tuition_in_state' => '960', 'tuition_out_state' => '11000', 'website_url' => 'https://www.kuleuven.be', 'description' => 'Belgium\'s largest university with top-20 medicine program.'],
            ['name_en' => 'Ghent University (UGent)', 'name_ar' => 'جامعة غنت', 'country_name' => 'Belgium', 'city' => 'Ghent', 'type' => 'Public', 'tuition_in_state' => '1090', 'tuition_out_state' => '9000', 'website_url' => 'https://www.ugent.be', 'description' => 'Leading research university with comprehensive programs.'],
            ['name_en' => 'Université Libre de Bruxelles (ULB)', 'name_ar' => 'الجامعة الحرة بروكسل', 'country_name' => 'Belgium', 'city' => 'Brussels', 'type' => 'Public', 'tuition_in_state' => '835', 'tuition_out_state' => '5000', 'website_url' => 'https://www.ulb.be', 'description' => 'French-speaking university with research excellence.'],
            ['name_en' => 'Université Catholique de Louvain (UCLouvain)', 'name_ar' => 'الجامعة الكاثوليكية لوفان', 'country_name' => 'Belgium', 'city' => 'Louvain-la-Neuve', 'type' => 'Public', 'tuition_in_state' => '992', 'tuition_out_state' => '8000', 'website_url' => 'https://uclouvain.be', 'description' => 'Catholic university with comprehensive programs.'],
            ['name_en' => 'Vrije Universiteit Brussel (VUB)', 'name_ar' => 'الجامعة الحرة بروكسل', 'country_name' => 'Belgium', 'city' => 'Brussels', 'type' => 'Public', 'tuition_in_state' => '1092', 'tuition_out_state' => '9000', 'website_url' => 'https://www.vub.be', 'description' => 'Dutch-speaking university with technology focus.'],

            
            // 🇮🇹 Italy
            ['name_en' => 'University of Bologna (UNIBO)', 'name_ar' => 'جامعة بولونيا', 'country_name' => 'Italy', 'city' => 'Bologna', 'type' => 'Public', 'tuition_in_state' => '850', 'tuition_out_state' => '3500', 'website_url' => 'https://www.unibo.it', 'description' => 'Western world\'s oldest university with comprehensive programs.'],
            ['name_en' => 'Polytechnic University of Milan (Polimi)', 'name_ar' => 'الجامعة المتعددة التقنيات ميلانو', 'country_name' => 'Italy', 'city' => 'Milan', 'type' => 'Public', 'tuition_in_state' => '2000', 'tuition_out_state' => '10000', 'website_url' => 'https://www.polimi.it', 'description' => 'Top engineering and architecture university in Italy.'],
            ['name_en' => 'Bocconi University', 'name_ar' => 'جامعة بوككوني', 'country_name' => 'Italy', 'city' => 'Milan', 'type' => 'Private', 'tuition_in_state' => '14000', 'tuition_out_state' => '16000', 'website_url' => 'https://www.unibocconi.eu', 'description' => 'Top-ranked business school in Italy.'],
            ['name_en' => 'Sapienza University of Rome', 'name_ar' => 'جامعة سابينزا روما', 'country_name' => 'Italy', 'city' => 'Rome', 'type' => 'Public', 'tuition_in_state' => '1000', 'tuition_out_state' => '3500', 'website_url' => 'https://www.uniroma1.it', 'description' => 'Largest university in Europe with comprehensive programs.'],
            ['name_en' => 'Scuola Normale Superiore (SNS)', 'name_ar' => 'المدرسة العليا العادية', 'country_name' => 'Italy', 'city' => 'Pisa', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.sns.it', 'description' => 'Elite university with full scholarships for all students.'],
            ['name_en' => 'University of Padua (UniPD)', 'name_ar' => 'جامعة بادوفا', 'country_name' => 'Italy', 'city' => 'Padua', 'type' => 'Public', 'tuition_in_state' => '800', 'tuition_out_state' => '3500', 'website_url' => 'https://www.unipd.it', 'description' => 'Historic university with research excellence.'],
            ['name_en' => 'University of Naples Federico II', 'name_ar' => 'جامعة نابولي فيديريكو الثاني', 'country_name' => 'Italy', 'city' => 'Naples', 'type' => 'Public', 'tuition_in_state' => '800', 'tuition_out_state' => '3000', 'website_url' => 'https://www.unina.it', 'description' => 'World\'s oldest state university.'],

            // 🇵🇹 Portugal
            ['name_en' => 'University of Lisbon (ULisboa)', 'name_ar' => 'جامعة لشبونة', 'country_name' => 'Portugal', 'city' => 'Lisbon', 'type' => 'Public', 'tuition_in_state' => '697', 'tuition_out_state' => '7000', 'website_url' => 'https://www.ulisboa.pt', 'description' => 'Largest university in Portugal with comprehensive programs.'],
            ['name_en' => 'University of Porto (UP)', 'name_ar' => 'جامعة بورتو', 'country_name' => 'Portugal', 'city' => 'Porto', 'type' => 'Public', 'tuition_in_state' => '697', 'tuition_out_state' => '7000', 'website_url' => 'https://www.up.pt', 'description' => 'Leading university in northern Portugal.'],
            ['name_en' => 'NOVA University Lisbon (UNL)', 'name_ar' => 'جامعة نوفا لشبونة', 'country_name' => 'Portugal', 'city' => 'Lisbon', 'type' => 'Public', 'tuition_in_state' => '697', 'tuition_out_state' => '7000', 'website_url' => 'https://www.unl.pt', 'description' => 'Modern university with top economics school.'],
            ['name_en' => 'University of Coimbra (UC)', 'name_ar' => 'جامعة كويمبرا', 'country_name' => 'Portugal', 'city' => 'Coimbra', 'type' => 'Public', 'tuition_in_state' => '697', 'tuition_out_state' => '7000', 'website_url' => 'https://www.uc.pt', 'description' => 'One of the oldest universities in the world.'],

            // 🇵🇱 Poland
            ['name_en' => 'University of Warsaw (UW)', 'name_ar' => 'جامعة وارسو', 'country_name' => 'Poland', 'city' => 'Warsaw', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '8000', 'website_url' => 'https://www.uw.edu.pl', 'description' => 'Poland\'s largest university with comprehensive programs.'],
            ['name_en' => 'Jagiellonian University (UJ)', 'name_ar' => 'جامعة ياغيلونيا', 'country_name' => 'Poland', 'city' => 'Kraków', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '8000', 'website_url' => 'https://www.uj.edu.pl', 'description' => 'Poland\'s oldest university with academic excellence.'],
            ['name_en' => 'Warsaw University of Technology (PW)', 'name_ar' => 'الجامعة التقنية وارسو', 'country_name' => 'Poland', 'city' => 'Warsaw', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '8000', 'website_url' => 'https://www.pw.edu.pl', 'description' => 'Leading technical university in Poland.'],
            ['name_en' => 'AGH University of Krakow', 'name_ar' => 'جامعة AGH كراكوف', 'country_name' => 'Poland', 'city' => 'Kraków', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '7000', 'website_url' => 'https://www.agh.edu.pl', 'description' => 'Top technical university with mining and engineering focus.'],
            ['name_en' => 'Gdańsk University of Technology (PG)', 'name_ar' => 'جامعة غدانسك للتكنولوجيا', 'country_name' => 'Poland', 'city' => 'Gdańsk', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '8000', 'website_url' => 'https://pg.edu.pl', 'description' => 'Leading technical university in northern Poland.'],

            // 🇨🇿 Czech Republic
            ['name_en' => 'Charles University (UK)', 'name_ar' => 'جامعة تشارلز', 'country_name' => 'Czech Republic', 'city' => 'Prague', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '16000', 'website_url' => 'https://www.cuni.cz', 'description' => 'Czech Republic\'s oldest university with academic excellence.'],
            ['name_en' => 'Czech Technical University in Prague (CVUT)', 'name_ar' => 'الجامعة التقنية التشيكية في براغ', 'country_name' => 'Czech Republic', 'city' => 'Prague', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '9000', 'website_url' => 'https://www.cvut.cz', 'description' => 'Leading technical university in Czech Republic.'],
            ['name_en' => 'Masaryk University (MUNI)', 'name_ar' => 'جامعة ماساريك', 'country_name' => 'Czech Republic', 'city' => 'Brno', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '7000', 'website_url' => 'https://www.muni.cz', 'description' => 'Modern university with comprehensive programs.'],
            ['name_en' => 'Brno University of Technology (VUT)', 'name_ar' => 'جامعة برنو للتكنولوجيا', 'country_name' => 'Czech Republic', 'city' => 'Brno', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '7000', 'website_url' => 'https://www.vut.cz', 'description' => 'Technical university with engineering excellence.'],

            // 🇭🇺 Hungary
            ['name_en' => 'Eötvös Loránd University (ELTE)', 'name_ar' => 'جامعة إوتفوش لوراند', 'country_name' => 'Hungary', 'city' => 'Budapest', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '9000', 'website_url' => 'https://www.elte.hu', 'description' => 'Hungary\'s largest university with sciences and humanities excellence.'],
            ['name_en' => 'Budapest University of Technology & Economics (BME)', 'name_ar' => 'جامعة بودابست للتكنولوجيا والاقتصاد', 'country_name' => 'Hungary', 'city' => 'Budapest', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '9000', 'website_url' => 'https://www.bme.hu', 'description' => 'Leading technical university in Hungary.'],
            ['name_en' => 'Semmelweis University', 'name_ar' => 'جامعة سميلفيس', 'country_name' => 'Hungary', 'city' => 'Budapest', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '16000', 'website_url' => 'https://semmelweis.hu', 'description' => 'Top medical university in Central Europe.'],
            ['name_en' => 'Corvinus University of Budapest', 'name_ar' => 'جامعة كورفينوس بودابست', 'country_name' => 'Hungary', 'city' => 'Budapest', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '7000', 'website_url' => 'https://www.corvinus.hu', 'description' => 'Leading business university in Hungary.'],
            ['name_en' => 'Central European University (CEU)', 'name_ar' => 'الجامعة الأوروبية المركزية', 'country_name' => 'Hungary', 'city' => 'Vienna/Budapest', 'type' => 'Private', 'tuition_in_state' => '5000', 'tuition_out_state' => '18000', 'website_url' => 'https://www.ceu.edu', 'description' => 'International university with social sciences focus.'],

            // 🇷🇴 Romania
            ['name_en' => 'Babeș-Bolyai University (UBB)', 'name_ar' => 'جامعة بابيش بولياي', 'country_name' => 'Romania', 'city' => 'Cluj-Napoca', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '5000', 'website_url' => 'https://www.ubbcluj.ro', 'description' => 'Leading university in Transylvania with comprehensive programs.'],
            ['name_en' => 'University of Bucharest', 'name_ar' => 'جامعة بوخارست', 'country_name' => 'Romania', 'city' => 'Bucharest', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '4500', 'website_url' => 'https://www.unibuc.ro', 'description' => 'Romania\'s largest university with academic excellence.'],
            ['name_en' => 'Politehnica University of Bucharest (UPB)', 'name_ar' => 'الجامعة المتعددة التقنيات بوخارست', 'country_name' => 'Romania', 'city' => 'Bucharest', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '4000', 'website_url' => 'https://www.upb.ro', 'description' => 'Leading technical university in Romania.'],

            // 🇷🇺 Russia
            ['name_en' => 'Moscow State University (MGU Lomonosov)', 'name_ar' => 'جامعة موسكو الحكومية', 'country_name' => 'Russia', 'city' => 'Moscow', 'type' => 'Public', 'tuition_in_state' => '2600', 'tuition_out_state' => '5000', 'website_url' => 'https://www.msu.ru', 'description' => 'Russia\'s most prestigious university.'],
            ['name_en' => 'Saint Petersburg State University (SPBU)', 'name_ar' => 'جامعة سانت بطرسبرغ الحكومية', 'country_name' => 'Russia', 'city' => 'St. Petersburg', 'type' => 'Public', 'tuition_in_state' => '2000', 'tuition_out_state' => '4400', 'website_url' => 'https://spbu.ru', 'description' => 'Leading university in northwestern Russia.'],
            ['name_en' => 'Bauman Moscow State Technical University (BMSTU)', 'name_ar' => 'الجامعة التقنية الحكومية باومان موسكو', 'country_name' => 'Russia', 'city' => 'Moscow', 'type' => 'Public', 'tuition_in_state' => '2000', 'tuition_out_state' => '3300', 'website_url' => 'https://bmstu.ru', 'description' => 'Top engineering university in Russia.'],
            ['name_en' => 'ITMO University', 'name_ar' => 'جامعة ITMO', 'country_name' => 'Russia', 'city' => 'St. Petersburg', 'type' => 'Public', 'tuition_in_state' => '200000', 'tuition_out_state' => '350000', 'website_url' => 'https://itmo.ru', 'description' => 'Leading IT university with innovation focus.'],
            ['name_en' => 'National Research University Higher School of Economics (HSE)', 'name_ar' => 'الجامعة الوطنية للبحوث - المدرسة العليا للاقتصاد', 'country_name' => 'Russia', 'city' => 'Moscow', 'type' => 'Public', 'tuition_in_state' => '2800', 'tuition_out_state' => '5000', 'website_url' => 'https://www.hse.ru', 'description' => 'Top economics and social sciences university.'],
            ['name_en' => 'Novosibirsk State University (NSU)', 'name_ar' => 'جامعة نوفوسيبيرسك الحكومية', 'country_name' => 'Russia', 'city' => 'Novosibirsk', 'type' => 'Public', 'tuition_in_state' => '150000', 'tuition_out_state' => '280000', 'website_url' => 'https://www.nsu.ru', 'description' => 'Leading university in Siberia with sciences focus.'],
            ['name_en' => 'Tomsk State University', 'name_ar' => 'جامعة تومسك الحكومية', 'country_name' => 'Russia', 'city' => 'Tomsk', 'type' => 'Public', 'tuition_in_state' => '2000', 'tuition_out_state' => '4000', 'website_url' => 'https://www.tsu.ru', 'description' => 'Major research university in Siberia.'],
            ['name_en' => 'Ural Federal University (UrFU)', 'name_ar' => 'الجامعة الاتحادية الأورالية', 'country_name' => 'Russia', 'city' => 'Yekaterinburg', 'type' => 'Public', 'tuition_in_state' => '2000', 'tuition_out_state' => '4000', 'website_url' => 'https://urfu.ru', 'description' => 'Leading university in the Urals region.'],
            ['name_en' => 'Kazan Federal University (KFU)', 'name_ar' => 'الجامعة الاتحادية قازان', 'country_name' => 'Russia', 'city' => 'Kazan', 'type' => 'Public', 'tuition_in_state' => '1800', 'tuition_out_state' => '3500', 'website_url' => 'https://kpfu.ru', 'description' => 'Major university in the Volga region.'],
            ['name_en' => 'Far Eastern Federal University (FEFU)', 'name_ar' => 'الجامعة الاتحادية الشرق أقصى', 'country_name' => 'Russia', 'city' => 'Vladivostok', 'type' => 'Public', 'tuition_in_state' => '1800', 'tuition_out_state' => '3500', 'website_url' => 'https://www.dvfu.ru', 'description' => 'Leading university in the Russian Far East.'],

            
            // 🇧🇾 Belarus
            ['name_en' => 'Belarusian State University (BSU)', 'name_ar' => 'الجامعة البيلاروسية الحكومية', 'country_name' => 'Belarus', 'city' => 'Minsk', 'type' => 'Public', 'tuition_in_state' => '3000', 'tuition_out_state' => '5500', 'website_url' => 'https://www.bsu.by', 'description' => 'Belarus\'s largest university with comprehensive programs.'],
            ['name_en' => 'Belarusian State Technical University (BNTU)', 'name_ar' => 'الجامعة التقنية البيلاروسية الحكومية', 'country_name' => 'Belarus', 'city' => 'Minsk', 'type' => 'Public', 'tuition_in_state' => '2500', 'tuition_out_state' => '4500', 'website_url' => 'https://www.bntu.by', 'description' => 'Leading technical university in Belarus.'],

            // 🇰🇿 Kazakhstan
            ['name_en' => 'Nazarbayev University (NU)', 'name_ar' => 'جامعة نزارباييف', 'country_name' => 'Kazakhstan', 'city' => 'Astana', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '15000', 'website_url' => 'https://nu.edu.kz', 'description' => 'Premier research university in Central Asia.'],
            ['name_en' => 'Al-Farabi Kazakh National University (KazNU)', 'name_ar' => 'الجامعة الوطنية الكازاخية أل فارابي', 'country_name' => 'Kazakhstan', 'city' => 'Almaty', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '4000', 'website_url' => 'https://www.kaznu.kz', 'description' => 'Oldest and largest university in Kazakhstan.'],

            // 🇦🇿 Azerbaijan
            ['name_en' => 'Azerbaijan State Oil and Industry University (ASOIU)', 'name_ar' => 'جامعة أذربيجان الحكومية للنفط والصناعة', 'country_name' => 'Azerbaijan', 'city' => 'Baku', 'type' => 'Public', 'tuition_in_state' => '2000', 'tuition_out_state' => '5000', 'website_url' => 'https://asoiu.edu.az', 'description' => 'Leading technical university focused on oil and gas.'],
            ['name_en' => 'Baku State University', 'name_ar' => 'جامعة باكو الحكومية', 'country_name' => 'Azerbaijan', 'city' => 'Baku', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '4000', 'website_url' => 'https://bsu.edu.az', 'description' => 'Premier comprehensive university in Azerbaijan.'],

            // 🇬🇪 Georgia
            ['name_en' => 'Tbilisi State University (TSU)', 'name_ar' => 'جامعة تبليسي الحكومية', 'country_name' => 'Georgia', 'city' => 'Tbilisi', 'type' => 'Public', 'tuition_in_state' => '2000', 'tuition_out_state' => '4500', 'website_url' => 'https://www.tsu.ge', 'description' => 'Georgia\'s largest university with comprehensive programs.'],
            ['name_en' => 'Georgian Technical University (GTU)', 'name_ar' => 'الجامعة التقنية الجورجية', 'country_name' => 'Georgia', 'city' => 'Tbilisi', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '3500', 'website_url' => 'https://www.gtu.ge', 'description' => 'Leading technical university in Georgia.'],

            // 🇦🇲 Armenia
            ['name_en' => 'Yerevan State University (YSU)', 'name_ar' => 'جامعة يريفان الحكومية', 'country_name' => 'Armenia', 'city' => 'Yerevan', 'type' => 'Public', 'tuition_in_state' => '1200', 'tuition_out_state' => '3500', 'website_url' => 'https://www.ysu.am', 'description' => 'Armenia\'s largest university with comprehensive programs.'],
            ['name_en' => 'American University of Armenia (AUA)', 'name_ar' => 'الجامعة الأمريكية في أرمينيا', 'country_name' => 'Armenia', 'city' => 'Yerevan', 'type' => 'Private', 'tuition_in_state' => '8000', 'tuition_out_state' => '12000', 'website_url' => 'https://aua.am', 'description' => 'American-style university with English instruction.'],

            // 🇲🇩 Moldova
            ['name_en' => 'Moldova State University (MSU)', 'name_ar' => 'جامعة مولدوفا الحكومية', 'country_name' => 'Moldova', 'city' => 'Chișinău', 'type' => 'Public', 'tuition_in_state' => '1500', 'tuition_out_state' => '3000', 'website_url' => 'https://www.usm.md', 'description' => 'Moldova\'s largest university with comprehensive programs.'],

            // 🇬🇷 Greece
            ['name_en' => 'National & Kapodistrian University of Athens (NKUA)', 'name_ar' => 'الجامعة الوطنية والكابوديستريانية أثينا', 'country_name' => 'Greece', 'city' => 'Athens', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '1000', 'website_url' => 'https://en.uoa.gr', 'description' => 'Greece\'s largest university with academic excellence.'],
            ['name_en' => 'Aristotle University of Thessaloniki (AUTH)', 'name_ar' => 'جامعة أرسطو تسالونيكي', 'country_name' => 'Greece', 'city' => 'Thessaloniki', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '1000', 'website_url' => 'https://www.auth.gr', 'description' => 'Largest university in northern Greece.'],

            // 🇮🇪 Ireland
            ['name_en' => 'Trinity College Dublin (TCD)', 'name_ar' => 'كلية ترينيتي دبلن', 'country_name' => 'Ireland', 'city' => 'Dublin', 'type' => 'Public', 'tuition_in_state' => '7500', 'tuition_out_state' => '35000', 'website_url' => 'https://www.tcd.ie', 'description' => 'Ireland\'s oldest university with academic excellence.'],
            ['name_en' => 'University College Dublin (UCD)', 'name_ar' => 'كلية دبلن الجامعية', 'country_name' => 'Ireland', 'city' => 'Dublin', 'type' => 'Public', 'tuition_in_state' => '6000', 'tuition_out_state' => '32000', 'website_url' => 'https://www.ucd.ie', 'description' => 'Ireland\'s largest university with comprehensive programs.'],
            ['name_en' => 'University College Cork (UCC)', 'name_ar' => 'كلية كورك الجامعية', 'country_name' => 'Ireland', 'city' => 'Cork', 'type' => 'Public', 'tuition_in_state' => '6000', 'tuition_out_state' => '27000', 'website_url' => 'https://www.ucc.ie', 'description' => 'Leading university in southern Ireland.'],

            // 🇱🇺 Luxembourg
            ['name_en' => 'University of Luxembourg (UL)', 'name_ar' => 'جامعة لوكسمبورغ', 'country_name' => 'Luxembourg', 'city' => 'Luxembourg City', 'type' => 'Public', 'tuition_in_state' => '400', 'tuition_out_state' => '400', 'website_url' => 'https://wwwen.uni.lu', 'description' => 'Luxembourg\'s only university with multilingual focus.'],

            
            
            // 🇭🇷 Croatia
            ['name_en' => 'University of Zagreb', 'name_ar' => 'جامعة زغرب', 'country_name' => 'Croatia', 'city' => 'Zagreb', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '5000', 'website_url' => 'https://www.unizg.hr', 'description' => 'Croatia\'s largest university with comprehensive programs.'],

            
            // 🇧🇬 Bulgaria
            ['name_en' => 'Sofia University (SU St. Kliment Ohridski)', 'name_ar' => 'جامعة صوفيا', 'country_name' => 'Bulgaria', 'city' => 'Sofia', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '5000', 'website_url' => 'https://www.uni-sofia.bg', 'description' => 'Bulgaria\'s oldest university with comprehensive programs.'],
            ['name_en' => 'Technical University of Sofia (TU-Sofia)', 'name_ar' => 'الجامعة التقنية صوفيا', 'country_name' => 'Bulgaria', 'city' => 'Sofia', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '4000', 'website_url' => 'https://www.tu-sofia.bg', 'description' => 'Leading technical university in Bulgaria.'],

            // 🇱🇻 Latvia
            ['name_en' => 'University of Latvia (LU)', 'name_ar' => 'جامعة لاتفيا', 'country_name' => 'Latvia', 'city' => 'Riga', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '7000', 'website_url' => 'https://www.lu.lv', 'description' => 'Latvia\'s largest university with comprehensive programs.'],
            ['name_en' => 'Riga Technical University (RTU)', 'name_ar' => 'جامعة ريغا التقنية', 'country_name' => 'Latvia', 'city' => 'Riga', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '7000', 'website_url' => 'https://www.rtu.lv', 'description' => 'Leading technical university in Latvia.'],

            // 🇱🇹 Lithuania
            ['name_en' => 'Vilnius University (VU)', 'name_ar' => 'جامعة فيلنيوس', 'country_name' => 'Lithuania', 'city' => 'Vilnius', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '8000', 'website_url' => 'https://www.vu.lt', 'description' => 'Lithuania\'s oldest university with comprehensive programs.'],
            ['name_en' => 'Kaunas University of Technology (KTU)', 'name_ar' => 'جامعة كاوناس للتكنولوجيا', 'country_name' => 'Lithuania', 'city' => 'Kaunas', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '7500', 'website_url' => 'https://en.ktu.edu', 'description' => 'Leading technical university in Lithuania.'],

            // 🇪🇪 Estonia
            ['name_en' => 'University of Tartu (UT)', 'name_ar' => 'جامعة تارتو', 'country_name' => 'Estonia', 'city' => 'Tartu', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '8000', 'website_url' => 'https://www.ut.ee', 'description' => 'Estonia\'s largest university with academic excellence.'],
            ['name_en' => 'Tallinn University of Technology (TalTech)', 'name_ar' => 'جامعة تالين للتكنولوجيا', 'country_name' => 'Estonia', 'city' => 'Tallinn', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '6000', 'website_url' => 'https://www.taltech.ee', 'description' => 'Leading technical university in Estonia.'],

            // 🇨🇾 Cyprus
            ['name_en' => 'University of Cyprus (UCY)', 'name_ar' => 'جامعة قبرص', 'country_name' => 'Cyprus', 'city' => 'Nicosia', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '6800', 'website_url' => 'https://www.ucy.ac.cy', 'description' => 'Cyprus\'s largest university with comprehensive programs.'],

            // 🇲🇹 Malta
            ['name_en' => 'University of Malta (UoM)', 'name_ar' => 'جامعة مالطا', 'country_name' => 'Malta', 'city' => 'Msida', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '15000', 'website_url' => 'https://www.um.edu.mt', 'description' => 'Malta\'s largest university with comprehensive programs.'],

            // 🇮🇸 Iceland
            ['name_en' => 'University of Iceland (HÍ)', 'name_ar' => 'جامعة أيسلندا', 'country_name' => 'Iceland', 'city' => 'Reykjavik', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '0', 'website_url' => 'https://www.hi.is', 'description' => 'Iceland\'s largest university with comprehensive programs.'],

            // 🇦🇱 Albania
            ['name_en' => 'University of Tirana', 'name_ar' => 'جامعة تيرانا', 'country_name' => 'Albania', 'city' => 'Tirana', 'type' => 'Public', 'tuition_in_state' => '0', 'tuition_out_state' => '1200', 'website_url' => 'https://www.unitir.edu.al', 'description' => 'Albania\'s largest university with comprehensive programs.'],

            // 🇹🇷 Turkey
            ['name_en' => 'Middle East Technical University (METU/ODTÜ)', 'name_ar' => 'جامعة الشرق الأوسط التقنية', 'country_name' => 'Turkey', 'city' => 'Ankara', 'type' => 'Public', 'tuition_in_state' => '300', 'tuition_out_state' => '800', 'website_url' => 'https://www.metu.edu.tr', 'description' => 'Turkey\'s leading technical university.'],
            ['name_en' => 'Boğaziçi University', 'name_ar' => 'جامعة بغازي', 'country_name' => 'Turkey', 'city' => 'Istanbul', 'type' => 'Public', 'tuition_in_state' => '200', 'tuition_out_state' => '600', 'website_url' => 'https://www.boun.edu.tr', 'description' => 'Top university in Turkey with comprehensive programs.'],
            ['name_en' => 'Istanbul Technical University (ITU)', 'name_ar' => 'الجامعة التقنية إسطنبول', 'country_name' => 'Turkey', 'city' => 'Istanbul', 'type' => 'Public', 'tuition_in_state' => '200', 'tuition_out_state' => '600', 'website_url' => 'https://www.itu.edu.tr', 'description' => 'Leading technical university in Istanbul.'],
            ['name_en' => 'Bilkent University', 'name_ar' => 'جامعة بيلكنت', 'country_name' => 'Turkey', 'city' => 'Ankara', 'type' => 'Private', 'tuition_in_state' => '10000', 'tuition_out_state' => '16000', 'website_url' => 'https://www.bilkent.edu.tr', 'description' => 'Top private university in Turkey.'],
            ['name_en' => 'Koç University', 'name_ar' => 'جامعة كوتش', 'country_name' => 'Turkey', 'city' => 'Istanbul', 'type' => 'Private', 'tuition_in_state' => '12000', 'tuition_out_state' => '18000', 'website_url' => 'https://www.ku.edu.tr', 'description' => 'Leading private university in Turkey.'],

            // 🇨🇳 China
            ['name_en' => 'Peking University (PKU)', 'name_ar' => 'جامعة بكين', 'country_name' => 'China', 'city' => 'Beijing', 'type' => 'Public', 'tuition_in_state' => '4000', 'tuition_out_state' => '6000', 'website_url' => 'https://www.pku.edu.cn', 'description' => 'China\'s most prestigious university.'],
            ['name_en' => 'Tsinghua University', 'name_ar' => 'جامعة تسينغهوا', 'country_name' => 'China', 'city' => 'Beijing', 'type' => 'Public', 'tuition_in_state' => '4000', 'tuition_out_state' => '6000', 'website_url' => 'https://www.tsinghua.edu.cn', 'description' => 'China\'s top university for engineering and sciences.'],
            ['name_en' => 'Fudan University', 'name_ar' => 'جامعة فودان', 'country_name' => 'China', 'city' => 'Shanghai', 'type' => 'Public', 'tuition_in_state' => '3200', 'tuition_out_state' => '5500', 'website_url' => 'https://www.fudan.edu.cn', 'description' => 'Leading comprehensive university in Shanghai.'],
            ['name_en' => 'Shanghai Jiao Tong University (SJTU)', 'name_ar' => 'جامعة شانغهاي جياو تونغ', 'country_name' => 'China', 'city' => 'Shanghai', 'type' => 'Public', 'tuition_in_state' => '3600', 'tuition_out_state' => '5800', 'website_url' => 'https://www.sjtu.edu.cn', 'description' => 'Top engineering university in Shanghai.'],
            ['name_en' => 'Zhejiang University', 'name_ar' => 'جامعة تشجيانغ', 'country_name' => 'China', 'city' => 'Hangzhou', 'type' => 'Public', 'tuition_in_state' => '3200', 'tuition_out_state' => '5200', 'website_url' => 'https://www.zju.edu.cn', 'description' => 'Leading comprehensive university in eastern China.'],
            ['name_en' => 'University of Science and Technology of China (USTC)', 'name_ar' => 'جامعة العلوم والتكنولوجيا الصينية', 'country_name' => 'China', 'city' => 'Hefei', 'type' => 'Public', 'tuition_in_state' => '3600', 'tuition_out_state' => '5000', 'website_url' => 'https://www.ustc.edu.cn', 'description' => 'Top university for sciences and technology.'],
            ['name_en' => 'Nanjing University', 'name_ar' => 'جامعة نانكينغ', 'country_name' => 'China', 'city' => 'Nanjing', 'type' => 'Public', 'tuition_in_state' => '3200', 'tuition_out_state' => '5200', 'website_url' => 'https://www.nju.edu.cn', 'description' => 'Leading comprehensive university in eastern China.'],
            ['name_en' => 'Wuhan University', 'name_ar' => 'جامعة ووهان', 'country_name' => 'China', 'city' => 'Wuhan', 'type' => 'Public', 'tuition_in_state' => '2600', 'tuition_out_state' => '5000', 'website_url' => 'https://www.whu.edu.cn', 'description' => 'Leading university in central China.'],
            ['name_en' => 'Sun Yat-sen University (SYSU)', 'name_ar' => 'جامعة سون يات سين', 'country_name' => 'China', 'city' => 'Guangzhou', 'type' => 'Public', 'tuition_in_state' => '2900', 'tuition_out_state' => '5100', 'website_url' => 'https://www.sysu.edu.cn', 'description' => 'Leading university in southern China.'],
            ['name_en' => 'Tongji University', 'name_ar' => 'جامعة تونغجي', 'country_name' => 'China', 'city' => 'Shanghai', 'type' => 'Public', 'tuition_in_state' => '3200', 'tuition_out_state' => '5500', 'website_url' => 'https://www.tongji.edu.cn', 'description' => 'Top architecture and engineering university.'],
            ['name_en' => 'Beijing Institute of Technology (BIT)', 'name_ar' => 'معهد بكين للتكنولوجيا', 'country_name' => 'China', 'city' => 'Beijing', 'type' => 'Public', 'tuition_in_state' => '3500', 'tuition_out_state' => '5500', 'website_url' => 'https://www.bit.edu.cn', 'description' => 'Leading technical university in Beijing.'],
            ['name_en' => 'Harbin Institute of Technology (HIT)', 'name_ar' => 'معهد هاربين للتكنولوجيا', 'country_name' => 'China', 'city' => 'Harbin', 'type' => 'Public', 'tuition_in_state' => '2900', 'tuition_out_state' => '5100', 'website_url' => 'https://www.hit.edu.cn', 'description' => 'Top engineering university in northeastern China.'],
            ['name_en' => 'Renmin University of China (RUC)', 'name_ar' => 'جامعة رنمين الصينية', 'country_name' => 'China', 'city' => 'Beijing', 'type' => 'Public', 'tuition_in_state' => '3200', 'tuition_out_state' => '5100', 'website_url' => 'https://www.ruc.edu.cn', 'description' => 'Top university for humanities and social sciences.'],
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
        
        echo "✅ Global Universities seeded: " . count($universities) . "\n";
    }
}
