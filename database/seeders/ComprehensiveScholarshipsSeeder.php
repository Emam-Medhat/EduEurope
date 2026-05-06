<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;
use App\Models\Country;
use App\Models\Degree;
use Illuminate\Support\Str;

class ComprehensiveScholarshipsSeeder extends Seeder
{
    public function run(): void
    {
        $scholarships = [
            [
                'title' => 'Rhodes Scholarship',
                'description' => 'Oldest international scholarship — study at Oxford University. Covers tuition, accommodation, travel, and living allowance. For leaders with academic excellence.',
                'description_ar' => 'أقدم منحة دولية - الدراسة في جامعة أكسفورد. تغطي الرسوم الدراسية والسكن والسفر وبدل المعيشة. للقادة مع التميز الأكاديمي.',
                'provider_name' => 'Rhodes Trust',
                'funding_type' => 'full',
                'country_name' => 'United Kingdom',
                'degree_name' => 'Master',
                'total_value' => 50000,
                'application_deadline' => '2026-10-15',
                'application_link' => 'https://www.rhodeshouse.ox.ac.uk/scholarships/apply',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Gates Cambridge Scholarship',
                'description' => 'Full-cost scholarship to study at University of Cambridge. Covers tuition, accommodation, travel, and living expenses.',
                'description_ar' => 'منحة تغطية التكاليف الكاملة للدراسة في جامعة كامبريدج. تغطي الرسوم الدراسية والسكن والسفر وتكاليف المعيشة.',
                'provider_name' => 'Bill & Melinda Gates Foundation',
                'funding_type' => 'full',
                'country_name' => 'United Kingdom',
                'degree_name' => 'PhD',
                'total_value' => 60000,
                'application_deadline' => '2026-12-01',
                'application_link' => 'https://www.gatescambridge.org/apply',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Chevening Scholarship',
                'description' => 'UK Government scholarship for future leaders. 1-year master\'s degree at any UK university. Covers tuition, flights, accommodation, living stipend.',
                'description_ar' => 'منحة حكومة المملكة المتحدة للقادة المستقبليين. ماجستير لمدة عام واحد في أي جامعة بريطانية. تغطي الرسوم الدراسية والرحلات والسكن وبدل المعيشة.',
                'provider_name' => 'UK Foreign, Commonwealth and Development Office',
                'funding_type' => 'full',
                'country_name' => 'United Kingdom',
                'degree_name' => 'Master',
                'total_value' => 45000,
                'application_deadline' => '2026-11-07',
                'application_link' => 'https://www.chevening.org/scholarships/',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Commonwealth Scholarship',
                'description' => 'For students from Commonwealth developing countries. Covers tuition, airfare, living allowance, thesis grants for postgraduate study in the UK.',
                'description_ar' => 'للطلاب من دول الكومنولث النامية. تغطي الرسوم الدراسية وتذاكر الطيران وبدل المعيشة ومنح الأطروحة للدراسات العليا في المملكة المتحدة.',
                'provider_name' => 'Commonwealth Scholarship Commission',
                'funding_type' => 'full',
                'country_name' => 'United Kingdom',
                'degree_name' => 'PhD',
                'total_value' => 40000,
                'application_deadline' => '2026-12-15',
                'application_link' => 'https://cscuk.fcdo.gov.uk/scholarships/',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Fulbright Program',
                'description' => 'US Government program for international students to study/research in America. Covers tuition, flights, health insurance, living stipend.',
                'description_ar' => 'برنامج حكومة الولايات المتحدة للطلاب الدوليين للدراسة/البحث في أمريكا. تغطي الرسوم الدراسية والرحلات والتأمين الصحي وبدل المعيشة.',
                'provider_name' => 'U.S. Department of State',
                'funding_type' => 'full',
                'country_name' => 'United States',
                'degree_name' => 'Master',
                'total_value' => 55000,
                'application_deadline' => '2026-10-15',
                'application_link' => 'https://foreign.fulbrightonline.org/',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'DAAD Scholarship (Germany)',
                'description' => 'German Academic Exchange Service — most generous for studying in Germany. Covers tuition (often free), monthly stipend €861–€1,200, health insurance, travel.',
                'description_ar' => 'الخدمة الأكاديمية الألمانية للتبادل - الأكثر سخاء للدراسة في ألمانيا. تغطي الرسوم الدراسية (غالباً مجانية) وبدل شهري €861–€1,200 والتأمين الصحي والسفر.',
                'provider_name' => 'DAAD - German Academic Exchange Service',
                'funding_type' => 'full',
                'country_name' => 'Germany',
                'degree_name' => 'Master',
                'total_value' => 15000,
                'application_deadline' => '2026-07-15',
                'application_link' => 'https://www.daad.de',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Deutschlandstipendium',
                'description' => 'Joint German government & private sector scholarship for top students in German universities. €300/month for at least 2 semesters.',
                'description_ar' => 'منحة مشتركة بين الحكومة الألمانية والقطاع الخاص للطلاب المتفوقين في الجامعات الألمانية. €300 شهرياً لمدة 2 فصول دراسية على الأقل.',
                'provider_name' => 'German Federal Ministry of Education and Research',
                'funding_type' => 'partial',
                'country_name' => 'Germany',
                'degree_name' => 'Bachelor',
                'total_value' => 1800,
                'application_deadline' => '2026-05-31',
                'application_link' => 'https://www.deutschlandstipendium.de',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Eiffel Excellence Scholarship (France)',
                'description' => 'French government scholarship for Master\'s and PhD at top French universities/Grandes Écoles. Covers tuition, monthly stipend €1,181 (Master) / €1,400 (PhD), accommodation, health.',
                'description_ar' => 'منحة الحكومة الفرنسية للماجستير والدكتوراه في أفضل الجامعات والمدارس الكبرى الفرنسية. تغطي الرسوم الدراسية وبدل شهري €1,181 (ماجستير) / €1,400 (دكتوراه) والسكن والصحة.',
                'provider_name' => 'French Ministry for Europe and Foreign Affairs',
                'funding_type' => 'full',
                'country_name' => 'France',
                'degree_name' => 'Master',
                'total_value' => 20000,
                'application_deadline' => '2026-01-10',
                'application_link' => 'https://www.campusfrance.org/en/eiffel-scholarship-program-of-excellence',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Erasmus+ Scholarship',
                'description' => 'EU\'s flagship scholarship for studying in European countries. Covers tuition waiver + monthly grant €200–€700 depending on country pair.',
                'description_ar' => 'المنحة الرائدة للاتحاد الأوروبي للدراسة في الدول الأوروبية. تغطي إعفاء الرسوم الدراسية + منحة شهرية €200–€700 حسب زوج الدولة.',
                'provider_name' => 'European Commission',
                'funding_type' => 'partial',
                'country_name' => 'Netherlands',
                'degree_name' => 'Master',
                'total_value' => 8000,
                'application_deadline' => '2026-03-31',
                'application_link' => 'https://erasmus-plus.ec.europa.eu',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Holland Scholarship (Netherlands)',
                'description' => 'One-time €5,000 grant for non-EU students at Dutch universities. Offered by Dutch government + universities.',
                'description_ar' => 'منحة €5,000 لمرة واحدة للطلاب من خارج الاتحاد الأوروبي في الجامعات الهولندية. تقدمها الحكومة الهولندية + الجامعات.',
                'provider_name' => 'Dutch Ministry of Education, Culture and Science',
                'funding_type' => 'partial',
                'country_name' => 'Netherlands',
                'degree_name' => 'Bachelor',
                'total_value' => 5000,
                'application_deadline' => '2026-05-01',
                'application_link' => 'https://www.studyinholland.nl/scholarships/find-a-scholarship/holland-scholarship',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Swedish Institute (SI) Scholarship',
                'description' => 'Swedish government scholarship for Master\'s study in Sweden. Covers tuition, living costs ~SEK 11,000/month, travel, insurance.',
                'description_ar' => 'منحة الحكومة السويدية للدراسات العليا في السويد. تغطي الرسوم الدراسية وتكاليف المعيشة ~SEK 11,000/شهر والسفر والتأمين.',
                'provider_name' => 'Swedish Institute',
                'funding_type' => 'full',
                'country_name' => 'Sweden',
                'degree_name' => 'Master',
                'total_value' => 25000,
                'application_deadline' => '2026-02-15',
                'application_link' => 'https://si.se/en/apply/scholarships/swedish-institute-scholarships-for-global-professionals',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Swiss Government Excellence Scholarship (FCS)',
                'description' => 'For postgraduate and postdoctoral research in Switzerland. Covers tuition (very low), monthly stipend CHF 1,920, accommodation, health insurance.',
                'description_ar' => 'للبحث بعد التخرج وبعد الدكتوراه في سويسرا. تغطي الرسوم الدراسية (منخفضة جداً) وبدل شهري CHF 1,920 والسكن والتأمين الصحي.',
                'provider_name' => 'Swiss Federal Commission for Scholarships',
                'funding_type' => 'full',
                'country_name' => 'Switzerland',
                'degree_name' => 'PhD',
                'total_value' => 30000,
                'application_deadline' => '2026-09-30',
                'application_link' => 'https://www.sbfi.admin.ch/sbfi/en/home/education/scholarships-and-grants/swiss-government-excellence-scholarships.html',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'ETH Zurich Excellence Scholarship',
                'description' => 'For exceptional Master\'s students at ETH Zurich. Covers full tuition + CHF 12,000/year living stipend.',
                'description_ar' => 'للطلاب المتميزين في الماجستير في ETH زيورخ. تغطي الرسوم الدراسية الكاملة + CHF 12,000/سنة بدل معيشة.',
                'provider_name' => 'ETH Zurich',
                'funding_type' => 'full',
                'country_name' => 'Switzerland',
                'degree_name' => 'Master',
                'total_value' => 28000,
                'application_deadline' => '2026-04-15',
                'application_link' => 'https://ethz.ch/en/studies/financial/scholarships/excellencescholarship.html',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Stipendium Hungaricum (Hungary)',
                'description' => 'Hungarian government scholarship for Bachelor, Master, PhD study in Hungary. Covers tuition, accommodation, monthly stipend HUF 40,000–140,000, health.',
                'description_ar' => 'منحة الحكومة المجرية للبكالوريوس والماجستير والدكتوراه في المجر. تغطي الرسوم الدراسية والسكن وبدل شهري HUF 40,000–140,000 والصحة.',
                'provider_name' => 'Hungarian Government',
                'funding_type' => 'full',
                'country_name' => 'Hungary',
                'degree_name' => 'Master',
                'total_value' => 12000,
                'application_deadline' => '2026-01-31',
                'application_link' => 'https://stipendiumhungaricum.hu',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Türkiye Scholarships (YTB)',
                'description' => 'Turkish government scholarship for undergraduate, master\'s, PhD. Covers tuition, accommodation, monthly stipend $200–$700, flights, health insurance, language course.',
                'description_ar' => 'منحة الحكومة التركية للبكالوريوس والماجستير والدكتوراه. تغطي الرسوم الدراسية والسكن وبدل شهري $200–$700 والرحلات والتأمين الصحي ودورة اللغة.',
                'provider_name' => 'Türkiye Scholarships (YTB)',
                'funding_type' => 'full',
                'country_name' => 'Turkey',
                'degree_name' => 'Bachelor',
                'total_value' => 15000,
                'application_deadline' => '2026-02-28',
                'application_link' => 'https://www.turkiyeburslari.gov.tr',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Russian Government Scholarship',
                'description' => 'Study in Russia fully funded by Russian government. Covers tuition, accommodation in university dormitory, monthly stipend 1,500–7,000 RUB.',
                'description_ar' => 'الدراسة في روسيا ممولة بالكامل من قبل الحكومة الروسية. تغطي الرسوم الدراسية والسكن في سكن الجامعة وبدل شهري 1,500–7,000 روبل.',
                'provider_name' => 'Russian Government',
                'funding_type' => 'full',
                'country_name' => 'Russia',
                'degree_name' => 'Bachelor',
                'total_value' => 8000,
                'application_deadline' => '2026-05-15',
                'application_link' => 'https://education-in-russia.com',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'VLIR-UOS Scholarship (Belgium)',
                'description' => 'Belgian development cooperation scholarship for students from developing countries. Covers tuition, flights, accommodation, living costs.',
                'description_ar' => 'منحة التعاون التنموي البلجيكي للطلاب من الدول النامية. تغطي الرسوم الدراسية والرحلات والسكن وتكاليف المعيشة.',
                'provider_name' => 'VLIR-UOS',
                'funding_type' => 'full',
                'country_name' => 'Belgium',
                'degree_name' => 'Master',
                'total_value' => 18000,
                'application_deadline' => '2026-03-15',
                'application_link' => 'https://www.vliruos.be/en/scholarships',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'OeAD Ernst Mach Scholarship (Austria)',
                'description' => 'Austrian government scholarship for Master\'s and PhD study in Austria. Covers monthly stipend €1,050, supplementary grant, travel allowance.',
                'description_ar' => 'منحة الحكومة النمساوية للدراسات العليا والدكتوراه في النمسا. تغطي بدل شهري €1,050 ومنحة إضافية وبدل سفر.',
                'provider_name' => 'OeAD - Austrian Agency for International Cooperation in Education & Research',
                'funding_type' => 'full',
                'country_name' => 'Austria',
                'degree_name' => 'Master',
                'total_value' => 16000,
                'application_deadline' => '2026-03-01',
                'application_link' => 'https://oead.at/en/to-austria/grants-and-scholarships/ernst-mach-grant-worldwide',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'NAWA Scholarship (Poland)',
                'description' => 'Polish National Agency for Academic Exchange scholarship for study and research in Poland. Monthly stipend PLN 1,650.',
                'description_ar' => 'منحة الوكالة الوطنية البولندية للتبادل الأكاديمي للدراسة والبحث في بولندا. بدل شهري PLN 1,650.',
                'provider_name' => 'NAWA - Polish National Agency for Academic Exchange',
                'funding_type' => 'partial',
                'country_name' => 'Poland',
                'degree_name' => 'PhD',
                'total_value' => 6000,
                'application_deadline' => '2026-04-30',
                'application_link' => 'https://nawa.gov.pl',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Clarendon Scholarship (Oxford)',
                'description' => 'Full scholarship for graduate study at Oxford. Automatically considered based on merit. Covers fees and living costs.',
                'description_ar' => 'منحة كاملة للدراسات العليا في أكسفورد. تُعتبر تلقائياً على أساس الجدارة. تغطي الرسوم وتكاليف المعيشة.',
                'provider_name' => 'University of Oxford',
                'funding_type' => 'full',
                'country_name' => 'United Kingdom',
                'degree_name' => 'PhD',
                'total_value' => 55000,
                'application_deadline' => '2026-12-01',
                'application_link' => 'https://www.ox.ac.uk/clarendon',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Leiden Excellence Scholarship (LExS)',
                'description' => 'For non-EU students applying to a Leiden University Master\'s program. Covers 25%–100% of tuition fees.',
                'description_ar' => 'للطلاب من خارج الاتحاد الأوروبي المتقدمين لبرنامج الماجستير في جامعة لايدن. تغطي 25%–100% من الرسوم الدراسية.',
                'provider_name' => 'Leiden University',
                'funding_type' => 'partial',
                'country_name' => 'Netherlands',
                'degree_name' => 'Master',
                'total_value' => 20000,
                'application_deadline' => '2026-04-01',
                'application_link' => 'https://www.universiteitleiden.nl/en/education/study-in-leiden/fees-and-financing/leiden-university-excellence-scholarship',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Erasmus Mundus Joint Masters',
                'description' => 'EU-funded joint master\'s degrees across multiple European universities. Covers tuition, travel, insurance, living costs ~€1,000/month.',
                'description_ar' => 'درجات الماجستير المشتركة الممولة من الاتحاد الأوروبي عبر جامعات أوروبية متعددة. تغطي الرسوم والسفر والتأمين وتكاليف المعيشة ~€1,000/شهر.',
                'provider_name' => 'European Commission',
                'funding_type' => 'full',
                'country_name' => 'Netherlands',
                'degree_name' => 'Master',
                'total_value' => 30000,
                'application_deadline' => '2026-02-15',
                'application_link' => 'https://www.eacea.ec.europa.eu/scholarships/erasmus-mundus-joint-masters_en',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Karolinska Institute Scholarship (Sweden)',
                'description' => 'Full scholarship for non-EU/EEA students at KI covering tuition fees and monthly stipend for living costs.',
                'description_ar' => 'منحة كاملة للطلاب من خارج الاتحاد الأوروبي/المنطقة الاقتصادية الأوروبية في KI تغطي الرسوم الدراسية وبدل شهري لتكاليف المعيشة.',
                'provider_name' => 'Karolinska Institute',
                'funding_type' => 'full',
                'country_name' => 'Sweden',
                'degree_name' => 'Master',
                'total_value' => 27000,
                'application_deadline' => '2026-01-15',
                'application_link' => 'https://ki.se/en/education/scholarships-and-fees/scholarships-at-ki',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'ARES Scholarship (Belgium)',
                'description' => 'Belgian academic cooperation scholarship for students from developing countries. Covers tuition, accommodation, living allowance, insurance.',
                'description_ar' => 'منحة التعاون الأكاديمي البلجيكي للطلاب من الدول النامية. تغطي الرسوم الدراسية والسكن وبدل المعيشة والتأمين.',
                'provider_name' => 'ARES - Academy of Research and Higher Education',
                'funding_type' => 'full',
                'country_name' => 'Belgium',
                'degree_name' => 'Master',
                'total_value' => 20000,
                'application_deadline' => '2026-04-30',
                'application_link' => 'https://www.ares-ac.be/en/cooperation-au-developpement/bourses',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Czech Government Scholarship',
                'description' => 'Czech government scholarships for students from developing countries in collaboration with Ministry of Education. Covers tuition and living allowance.',
                'description_ar' => 'منح الحكومة التشيكية للطلاب من الدول النامية بالتعاون مع وزارة التعليم. تغطي الرسوم الدراسية وبدل المعيشة.',
                'provider_name' => 'Czech Ministry of Education, Youth and Sports',
                'funding_type' => 'full',
                'country_name' => 'Czech Republic',
                'degree_name' => 'Master',
                'total_value' => 12000,
                'application_deadline' => '2026-03-31',
                'application_link' => 'https://www.msmt.cz/eu-and-international-affairs/scholarship-programmes',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Romanian Government Scholarship',
                'description' => 'Romanian state scholarships for foreign citizens. Covers tuition, accommodation, monthly stipend for study in Romania.',
                'description_ar' => 'منح الدولة الرومانية للمواطنين الأجانب. تغطي الرسوم الدراسية والسكن وبدل شهري للدراسة في رومانيا.',
                'provider_name' => 'Romanian Government',
                'funding_type' => 'full',
                'country_name' => 'Romania',
                'degree_name' => 'Bachelor',
                'total_value' => 10000,
                'application_deadline' => '2026-05-15',
                'application_link' => 'https://www.studyinromania.gov.ro',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Bocconi International Merit Award',
                'description' => 'Merit-based scholarship at Bocconi University covering 25%–100% of tuition. One of Italy\'s most competitive business school scholarships.',
                'description_ar' => 'منحة تستند إلى الجدارة في جامعة بوككوني تغطي 25%–100% من الرسوم الدراسية. واحدة من أكثر منح مدارس الأعمال تنافسية في إيطاليا.',
                'provider_name' => 'Bocconi University',
                'funding_type' => 'partial',
                'country_name' => 'Italy',
                'degree_name' => 'Master',
                'total_value' => 30000,
                'application_deadline' => '2026-03-15',
                'application_link' => 'https://www.unibocconi.eu/wps/wcm/connect/bocconi/sitopubblico_en/navigation+tree/home/programs/master+of+science/admission/fees+and+financial+aid',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'Politecnico di Milano Excellence Scholarship',
                'description' => 'Merit-based scholarship for outstanding international students at Milan Polytechnic. Top engineering and design school in Italy.',
                'description_ar' => 'منحة تستند إلى الجدارة للطلاب الدوليين المتميزين في البوليتكنيك في ميلانو. أفضل مدرسة هندسة وتصميم في إيطاليا.',
                'provider_name' => 'Politecnico di Milano',
                'funding_type' => 'partial',
                'country_name' => 'Italy',
                'degree_name' => 'Master',
                'total_value' => 15000,
                'application_deadline' => '2026-04-30',
                'application_link' => 'https://www.polimi.it/en/programmes/scholarships',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'IKY Greek Scholarship (Greece)',
                'description' => 'Greek State Scholarship Foundation (IKY) scholarships for international students studying in Greece. Monthly stipend + partial fee coverage.',
                'description_ar' => 'منح مؤسسة المنح الحكومية اليونانية (IKY) للطلاب الدوليين الذين يدرسون في اليونان. بدل شهري + تغطية جزئية للرسوم.',
                'provider_name' => 'IKY - State Scholarships Foundation',
                'funding_type' => 'partial',
                'country_name' => 'Greece',
                'degree_name' => 'Master',
                'total_value' => 8000,
                'application_deadline' => '2026-06-30',
                'application_link' => 'https://www.iky.gr/en',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'INSEAD Scholarship',
                'description' => 'Multiple merit and need-based scholarships at INSEAD Business School for MBA candidates. Regional and diversity-based awards available.',
                'description_ar' => 'منح متعددة تستند إلى الجدارة والحاجة في مدرسة INSEAD للأعمال لمرشحي الماجستير في إدارة الأعمال. منح إقليمية وتنوعية متاحة.',
                'provider_name' => 'INSEAD Business School',
                'funding_type' => 'partial',
                'country_name' => 'France',
                'degree_name' => 'Master',
                'total_value' => 40000,
                'application_deadline' => '2026-03-15',
                'application_link' => 'https://www.insead.edu/master-programmes/mba/fees-scholarships',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ],
            [
                'title' => 'HEC Paris Scholarship',
                'description' => 'HEC Foundation merit scholarship covering up to 100% of tuition fees. For outstanding international students at HEC Paris.',
                'description_ar' => 'منحة الجدارة من مؤسسة HEC تغطي ما يصل إلى 100% من الرسوم الدراسية. للطلاب الدوليين المتميزين في HEC باريس.',
                'provider_name' => 'HEC Paris',
                'funding_type' => 'partial',
                'country_name' => 'France',
                'degree_name' => 'Master',
                'total_value' => '50000',
                'application_deadline' => '2026-04-15',
                'application_link' => 'https://www.hec.edu/en/msc-programs/practical-matters/fees/scholarships',
                'is_verified' => true,
                'is_featured' => true,
                'status' => 'published'
            ]
        ];

        $countries = Country::all()->keyBy('name_en');
        $degrees = Degree::all()->keyBy('name');
        
        foreach ($scholarships as $scholarshipData) {
            $country = $countries[$scholarshipData['country_name']] ?? null;
            $degree = $degrees[$scholarshipData['degree_name']] ?? null;
            
            if (!$country) {
                echo "Country '{$scholarshipData['country_name']}' not found!\n";
                continue;
            }
            
            if (!$degree) {
                echo "Degree '{$scholarshipData['degree_name']}' not found!\n";
                continue;
            }

            $scholarship = Scholarship::create([
                'title' => $scholarshipData['title'],
                'description' => $scholarshipData['description'],
                'description_ar' => $scholarshipData['description_ar'],
                'provider_name' => $scholarshipData['provider_name'],
                'funding_type' => $scholarshipData['funding_type'],
                'country_id' => $country->id,
                'degree_id' => $degree->id,
                'total_value' => $scholarshipData['total_value'],
                'application_deadline' => $scholarshipData['application_deadline'],
                'application_link' => $scholarshipData['application_link'],
                'is_verified' => $scholarshipData['is_verified'],
                'is_featured' => $scholarshipData['is_featured'],
                'status' => $scholarshipData['status'],
                'views_count' => 0,
                'saves_count' => 0,
                'slug' => Str::slug($scholarshipData['title']),
            ]);
            
            echo "✅ Created: {$scholarshipData['title']}\n";
        }
        
        echo "✅ Comprehensive Scholarships seeded: " . count($scholarships) . "\n";
    }
}
