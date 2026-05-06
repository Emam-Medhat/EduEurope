import json
import os

def structure_university_data():
    universities = [
        # --- USA: Harvard ---
        {
            "country_code": "USA", "name": "Harvard University", "name_ar": "جامعة هارفارد", "city": "Cambridge",
            "type": "private", "qs_ranking": 4, "founded_year": 1636, "website": "https://www.harvard.edu",
            "tuition_min": 59320, "tuition_max": 82000, "student_count": 23731, "acceptance_rate": 3.4,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/7/70/Harvard_University_logo.svg",
            "description": "Harvard is the oldest institution of higher learning in the United States.",
            "description_ar": "جامعة هارفارد هي أقدم وأعرق مؤسسة للتعليم العالي في الولايات المتحدة.",
            "faculties": [
                {"en": "Harvard College", "ar": "كلية هارفارد", "programs": [
                    {"en": "Computer Science", "ar": "علوم الحاسوب", "url": "https://www.seas.harvard.edu/computer-science"},
                    {"en": "Economics", "ar": "الاقتصاد", "url": "https://economics.harvard.edu/undergraduate-program"},
                    {"en": "Government", "ar": "العلوم السياسية", "url": "https://government.harvard.edu/"},
                    {"en": "Applied Mathematics", "ar": "الرياضيات التطبيقية", "url": "https://www.seas.harvard.edu/applied-mathematics"},
                    {"en": "Molecular and Cellular Biology", "ar": "البيولوجيا الجزيئية والخلوية", "url": "https://www.mcb.harvard.edu/undergraduate/"},
                    {"en": "Psychology", "ar": "علم النفس", "url": "https://psychology.harvard.edu/undergraduate"},
                    {"en": "History", "ar": "التاريخ", "url": "https://history.harvard.edu/undergraduate"},
                    {"en": "Philosophy", "ar": "الفلسفة", "url": "https://philosophy.harvard.edu/undergraduate"}
                ]}
            ]
        },
        # --- USA: Yale ---
        {
            "country_code": "USA", "name": "Yale University", "name_ar": "جامعة ييل", "city": "New Haven",
            "type": "private", "qs_ranking": 23, "founded_year": 1701, "website": "https://www.yale.edu",
            "tuition_min": 64700, "tuition_max": 93000, "student_count": 14500, "acceptance_rate": 4.4,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/2/2b/Yale_University_Shield_1.svg",
            "description": "Yale is a private Ivy League research university in New Haven, Connecticut.",
            "description_ar": "جامعة ييل هي جامعة بحثية خاصة في ولاية كونيتيكت، وهي ثالث أقدم مؤسسة للتعليم العالي في أمريكا.",
            "faculties": [
                {"en": "Yale College", "ar": "كلية ييل", "programs": [
                    {"en": "Global Affairs", "ar": "الشؤون العالمية", "url": "https://jackson.yale.edu/undergraduate/"},
                    {"en": "Architecture", "ar": "العمارة", "url": "https://architecture.yale.edu/admissions/undergraduate-admissions"},
                    {"en": "Cognitive Science", "ar": "علوم الإدراك", "url": "https://cogsci.yale.edu/"},
                    {"en": "Environmental Studies", "ar": "الدراسات البيئية", "url": "https://evst.yale.edu/"},
                    {"en": "Statistics and Data Science", "ar": "الإحصاء وعلم البيانات", "url": "https://statistics.yale.edu/undergraduate-studies"}
                ]}
            ]
        },
        # --- USA: Lehigh ---
        {
            "country_code": "USA", "name": "Lehigh University", "name_ar": "جامعة ليهاي", "city": "Bethlehem",
            "type": "private", "qs_ranking": 461, "founded_year": 1865,
            "website": "https://www2.lehigh.edu", "tuition_min": 66810, "tuition_max": 86100,
            "student_count": 7909, "acceptance_rate": 43.0,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/3/30/Lehigh_University_seal.svg",
            "description": "Lehigh is a premier private research university in Pennsylvania, known for its strong engineering and business programs.",
            "description_ar": "جامعة ليهاي هي جامعة بحثية خاصة مرموقة في بنسلفانيا، تشتهر ببرامجها القوية في الهندسة وإدارة الأعمال وتصنف ضمن الأفضل في العوائد على الاستثمار.",
            "faculties": [
                {"en": "P.C. Rossin College of Engineering and Applied Science", "ar": "كلية الهندسة والعلوم التطبيقية", "programs": [
                    {"en": "Computer Science", "ar": "علوم الحاسوب", "url": "https://engineering.lehigh.edu/cse/undergraduate"},
                    {"en": "Mechanical Engineering", "ar": "الهندسة الميكانيكية", "url": "https://me.lehigh.edu/undergraduate"},
                    {"en": "Industrial and Systems Engineering", "ar": "الهندسة الصناعية ونظم الإدارة", "url": "https://ise.lehigh.edu/undergraduate"}
                ]},
                {"en": "College of Business", "ar": "كلية إدارة الأعمال", "programs": [
                    {"en": "Finance", "ar": "التمويل", "url": "https://business.lehigh.edu/undergraduate/finance"},
                    {"en": "Accounting", "ar": "المحاسبة", "url": "https://business.lehigh.edu/undergraduate/accounting"}
                ]},
                {"en": "College of Arts and Sciences", "ar": "كلية الآداب والعلوم", "programs": [
                    {"en": "Psychology", "ar": "علم النفس", "url": "https://psychology.lehigh.edu/undergraduate"},
                    {"en": "Economics", "ar": "الاقتصاد", "url": "https://economics.lehigh.edu/undergraduate"}
                ]}
            ]
        },
        # --- UK: Cambridge ---
        {
            "country_code": "GBR", "name": "University of Cambridge", "name_ar": "جامعة كامبريدج", "city": "Cambridge",
            "type": "public", "qs_ranking": 5, "founded_year": 1209, "website": "https://www.cam.ac.uk",
            "tuition_min": 26000, "tuition_max": 67000, "student_count": 24000, "acceptance_rate": 21.0,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/c/c3/University_of_Cambridge_coat_of_arms.svg",
            "description": "Cambridge is one of the world's oldest and most prestigious universities.",
            "description_ar": "جامعة كامبريدج هي واحدة من أقدم وأعرق الجامعات في العالم، تخرج منها 121 حائز على نوبل.",
            "faculties": [
                {"en": "Undergraduate Courses", "ar": "برامج البكالوريوس", "programs": [
                    {"en": "Computer Science", "ar": "علوم الحاسوب", "url": "https://www.undergraduate.study.cam.ac.uk/courses/computer-science"},
                    {"en": "Engineering", "ar": "الهندسة", "url": "https://www.undergraduate.study.cam.ac.uk/courses/engineering"},
                    {"en": "Law", "ar": "القانون", "url": "https://www.undergraduate.study.cam.ac.uk/courses/law"},
                    {"en": "Medicine", "ar": "الطب", "url": "https://www.undergraduate.study.cam.ac.uk/courses/medicine"},
                    {"en": "Natural Sciences", "ar": "العلوم الطبيعية", "url": "https://www.undergraduate.study.cam.ac.uk/courses/natural-sciences"},
                    {"en": "Economics", "ar": "الاقتصاد", "url": "https://www.undergraduate.study.cam.ac.uk/courses/economics"},
                    {"en": "Mathematics", "ar": "الرياضيات", "url": "https://www.undergraduate.study.cam.ac.uk/courses/mathematics"}
                ]}
            ]
        },
        # --- Germany: TUM ---
        {
            "country_code": "DEU", "name": "Technical University of Munich", "name_ar": "جامعة ميونخ التقنية", "city": "Munich",
            "type": "public", "qs_ranking": 37, "founded_year": 1868, "website": "https://www.tum.de",
            "tuition_min": 0, "tuition_max": 6000, "student_count": 52000, "acceptance_rate": 8.0,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/c/c8/Logo_of_the_Technical_University_of_Munich.svg",
            "description": "TUM is a leading technical university in Europe.",
            "description_ar": "جامعة TUM هي الجامعة التقنية الرائدة في ألمانيا وأوروبا، تشتهر بتميزها في الهندسة.",
            "faculties": [
                {"en": "Informatics & Computation", "ar": "المعلوماتية والحوسبة", "programs": [
                    {"en": "Informatics", "ar": "المعلوماتية", "url": "https://www.cit.tum.de/en/cit/studies/degree-programs/informatics-bsc/"},
                    {"en": "Information Systems", "ar": "نظم المعلومات", "url": "https://www.cit.tum.de/en/cit/studies/degree-programs/information-systems-bsc/"},
                    {"en": "Bioinformatics", "ar": "المعلوماتية الحيوية", "url": "https://www.cit.tum.de/en/cit/studies/degree-programs/bioinformatics-bsc/"}
                ]},
                {"en": "Engineering & Design", "ar": "الهندسة والتصميم", "programs": [
                    {"en": "Aerospace", "ar": "هندسة الطيران والفضاء", "url": "https://www.ed.tum.de/en/ed/studies/degree-programs/aerospace-bsc/"},
                    {"en": "Mechanical Engineering", "ar": "الهندسة الميكانيكية", "url": "https://www.ed.tum.de/en/ed/studies/degree-programs/mechanical-engineering-bsc/"},
                    {"en": "Architecture", "ar": "العمارة", "url": "https://www.ed.tum.de/en/ed/studies/degree-programs/architecture-bsc/"}
                ]}
            ]
        },
        # --- Netherlands: TU Delft ---
        {
            "country_code": "NLD", "name": "Delft University of Technology", "name_ar": "جامعة دلفت للتكنولوجيا", "city": "Delft",
            "type": "public", "qs_ranking": 49, "founded_year": 1842, "website": "https://www.tudelft.nl",
            "tuition_min": 17310, "tuition_max": 25600, "student_count": 27000, "acceptance_rate": 82.0,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/4/4e/TU_Delft_logo.svg",
            "description": "TU Delft is the largest and oldest Dutch public technological university.",
            "description_ar": "جامعة TU Delft هي أكبر وأقدم جامعة تقنية في هولندا وتعد من بين الأفضل في العالم في الهندسة.",
            "faculties": [
                {"en": "Bachelor Programs (English)", "ar": "برامج البكالوريوس (بالإنجليزي)", "programs": [
                    {"en": "Aerospace Engineering", "ar": "هندسة الطيران والفضاء", "url": "https://www.tudelft.nl/en/education/programmes/bachelors/ae/bsc-aerospace-engineering/"},
                    {"en": "Computer Science and Engineering", "ar": "علوم وهندسة الحاسوب", "url": "https://www.tudelft.nl/en/education/programmes/bachelors/cse/bsc-computer-science-and-engineering/"},
                    {"en": "Earth, Climate and Technology", "ar": "الأرض والمناخ والتكنولوجيا", "url": "https://www.tudelft.nl/en/education/programmes/bachelors/ect/bsc-earth-climate-and-technology/"},
                    {"en": "Nanobiology", "ar": "تكنولوجيا النانو الحيوية", "url": "https://www.tudelft.nl/en/education/programmes/bachelors/nb/bsc-nanobiology/"}
                ]}
            ]
        },
        # --- Switzerland: ETH Zurich ---
        {
            "country_code": "CHE", "name": "ETH Zurich", "name_ar": "المعهد الفدرالي السويسري للتكنولوجيا", "city": "Zurich",
            "type": "public", "qs_ranking": 7, "founded_year": 1855, "website": "https://www.ethz.ch",
            "tuition_min": 1500, "tuition_max": 1500, "student_count": 25000, "acceptance_rate": 27.0,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/9/99/ETH_Z%C3%BCrich_Logo_black.svg",
            "description": "ETH Zurich is a world-leading university for science and technology.",
            "description_ar": "المعهد الفدرالي السويسري (ETH Zurich) هو أحد أفضل مراكز الأبحاث والعلوم في العالم.",
            "faculties": [
                {"en": "Engineering Sciences", "ar": "العلوم الهندسية", "programs": [
                    {"en": "Computer Science", "ar": "علوم الحاسوب", "url": "https://inf.ethz.ch/studies/bachelor.html"},
                    {"en": "Electrical Engineering", "ar": "الهندسة الكهربائية", "url": "https://ee.ethz.ch/studies/bachelor.html"},
                    {"en": "Mechanical Engineering", "ar": "الهندسة الميكانيكية", "url": "https://mavt.ethz.ch/studies/bachelor.html"}
                ]},
                {"en": "Natural Sciences", "ar": "العلوم الطبيعية", "programs": [
                    {"en": "Physics", "ar": "الفيزياء", "url": "https://phys.ethz.ch/studies/bachelor.html"},
                    {"en": "Mathematics", "ar": "الالرياضيات", "url": "https://math.ethz.ch/studies/bachelor.html"},
                    {"en": "Chemistry", "ar": "الكيمياء", "url": "https://chem.ethz.ch/studies/bachelor.html"}
                ]}
            ]
        },
        # --- France: Sorbonne ---
        {
            "country_code": "FRA", "name": "Sorbonne University", "name_ar": "جامعة السوربون", "city": "Paris",
            "type": "public", "qs_ranking": 60, "founded_year": 1257, "website": "https://www.sorbonne-universite.fr",
            "tuition_min": 170, "tuition_max": 3770, "student_count": 55000, "acceptance_rate": 10.0,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/3/3b/Sorbonne_Universit%C3%A9_logo.svg",
            "description": "Sorbonne is a world-class research university in the heart of Paris.",
            "description_ar": "جامعة السوربون هي جامعة بحثية عالمية في قلب باريس، وتعد رمزاً للتعليم العالي في فرنسا.",
            "faculties": [
                {"en": "Science & Engineering", "ar": "العلوم والهندسة", "programs": [
                    {"en": "Mathematics", "ar": "الرياضيات", "url": "https://sciences.sorbonne-universite.fr/formation-sciences/licences/mathematiques"},
                    {"en": "Physics", "ar": "الفيزياء", "url": "https://sciences.sorbonne-universite.fr/formation-sciences/licences/physique"},
                    {"en": "Computer Science", "ar": "علوم الحاسوب", "url": "https://sciences.sorbonne-universite.fr/formation-sciences/licences/informatique"}
                ]}
            ]
        },
        # --- Japan: Tokyo ---
        {
            "country_code": "JPN", "name": "University of Tokyo", "name_ar": "جامعة طوكيو", "city": "Tokyo",
            "type": "public", "qs_ranking": 28, "founded_year": 1877, "website": "https://www.u-tokyo.ac.jp",
            "tuition_min": 4000, "tuition_max": 6000, "student_count": 28000, "acceptance_rate": 35.0,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/e/e1/University_of_Tokyo_Seal.svg",
            "description": "The University of Tokyo is Japan's most prestigious institution.",
            "description_ar": "جامعة طوكيو هي الجامعة الأكثر عراقة وتميزاً في اليابان.",
            "faculties": [
                {"en": "PEAK (English Programs)", "ar": "برامج اللغة الإنجليزية (PEAK)", "programs": [
                    {"en": "International Program on Japan in East Asia", "ar": "البرنامج الدولي لليابان في شرق آسيا", "url": "https://peak.c.u-tokyo.ac.jp/courses/jea/index.html"},
                    {"en": "International Program on Environmental Sciences", "ar": "البرنامج الدولي للعلوم البيئية", "url": "https://peak.c.u-tokyo.ac.jp/courses/es/index.html"}
                ]}
            ]
        },
        # --- USA: UNH ---
        {
            "country_code": "USA", "name": "University of New Hampshire", "name_ar": "جامعة نيوهامبشير", "city": "Durham",
            "type": "public", "qs_ranking": 901, "founded_year": 1866, "website": "https://www.unh.edu",
            "tuition_min": 16612, "tuition_max": 37774, "student_count": 14000, "acceptance_rate": 87.0,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/b/b3/University_of_New_Hampshire_logo.svg",
            "description": "UNH is a flagship public research university in New Hampshire, known for its research in space, ocean, and sustainability.",
            "description_ar": "جامعة نيوهامبشير هي الجامعة الحكومية الرائدة في الولاية، وتتميز بأبحاثها المتقدمة في الفضاء وعلوم المحيطات والاستدامة.",
            "faculties": [
                {"en": "College of Engineering and Physical Sciences", "ar": "كلية الهندسة والعلوم الفيزيائية", "programs": [
                    {"en": "Computer Science", "ar": "علوم الحاسوب", "url": "https://ceps.unh.edu/computer-science/program/bsc/computer-science-major"},
                    {"en": "Mechanical Engineering", "ar": "الهندسة الميكانيكية", "url": "https://ceps.unh.edu/mechanical-engineering/program/bsme/mechanical-engineering-major"},
                    {"en": "Electrical Engineering", "ar": "الهندسة الكهربائية", "url": "https://ceps.unh.edu/electrical-computer-engineering/program/bsee/electrical-engineering-major"},
                    {"en": "Analytics and Data Science", "ar": "التحليلات وعلم البيانات", "url": "https://ceps.unh.edu/analytics-data-science/program/bs/analytics-data-science-major"}
                ]},
                {"en": "Peter T. Paul College of Business and Economics", "ar": "كلية بيتر بول لإدارة الأعمال والاقتصاد", "programs": [
                    {"en": "Finance", "ar": "التمويل", "url": "https://paulcollege.unh.edu/business-administration/program/bs/finance-option"},
                    {"en": "Accounting", "ar": "المحاسبة", "url": "https://paulcollege.unh.edu/business-administration/program/bs/accounting-option"},
                    {"en": "Marketing", "ar": "التسويق", "url": "https://paulcollege.unh.edu/business-administration/program/bs/marketing-option"}
                ]},
                {"en": "College of Life Sciences and Agriculture", "ar": "كلية علوم الحياة والزراعة", "programs": [
                    {"en": "Biology", "ar": "علم الأحياء", "url": "https://colsa.unh.edu/biological-sciences/program/bs/biology-major"},
                    {"en": "Environmental Sciences", "ar": "علوم البيئة", "url": "https://colsa.unh.edu/natural-resources-environment/program/bs/environmental-sciences-major"},
                    {"en": "Animal Science", "ar": "علوم الحيوان", "url": "https://colsa.unh.edu/agriculture-nutrition-food-systems/program/bs/animal-science-major"}
                ]}
            ]
        },
        # --- China: Peking ---
        {
            "country_code": "CHN", "name": "Peking University", "name_ar": "جامعة بكين", "city": "Beijing",
            "type": "public", "qs_ranking": 14, "founded_year": 1898, "website": "https://english.pku.edu.cn",
            "tuition_min": 4000, "tuition_max": 8000, "student_count": 35000, "acceptance_rate": 1.0,
            "logo_url": "https://upload.wikimedia.org/wikipedia/commons/e/e1/Peking_University_logo.svg",
            "description": "Peking University is a major research university in China.",
            "description_ar": "جامعة بكين هي أول جامعة وطنية حديثة في الصين وتعتبر قمة التعليم العالي الصيني.",
            "faculties": [
                {"en": "International Programs", "ar": "البرامج الدولية", "programs": [
                    {"en": "Undergraduate Program (English-taught)", "ar": "برامج البكالوريوس (بالإنجليزي)", "url": "https://www.isd.pku.edu.cn/admission/undergraduate/index.html"}
                ]}
            ]
        }
    ]
    return universities

def structure_scholarship_data():
    scholarships = [
        {"title": "Gates Cambridge Scholarship", "title_ar": "منحة جيتس كامبريدج", "country_code": "GBR", "university_name": "University of Cambridge", "provider_name": "Gates Cambridge Trust", "provider_type": "private", "funding_type": "full", "monthly_stipend": 1600, "total_value": 45000, "description": "Fully funded scholarships for postgraduate study.", "description_ar": "منحة ممولة بالكامل للدراسات العليا في جامعة كامبريدج، أسسها بيل جيتس.", "url": "https://www.gatescambridge.org/"},
        {"title": "DAAD EPOS Scholarship", "title_ar": "منحة DAAD EPOS", "country_code": "DEU", "provider_name": "DAAD", "provider_type": "government", "funding_type": "full", "monthly_stipend": 992, "total_value": 40000, "description": "Scholarships for developmental courses in Germany.", "description_ar": "منحة الحكومة الألمانية للدراسات العليا المتعلقة بالتنمية.", "url": "https://www.daad.de/"},
        {"title": "Lester B. Pearson International Scholarship", "title_ar": "منحة ليستر بيرسون الدولية", "country_code": "CAN", "university_name": "University of Toronto", "provider_name": "U of T", "provider_type": "university", "funding_type": "full", "monthly_stipend": 1500, "total_value": 60000, "description": "U of T's most prestigious scholarship for international students.", "description_ar": "أهم وأرقى منحة في كندا للطلاب الدوليين في جامعة تورونتو.", "url": "https://future.utoronto.ca/pearson/"},
        {"title": "Lehigh Commitment (Full Tuition)", "title_ar": "التزام ليهاي (إعفاء كامل من الرسوم)", "country_code": "USA", "university_name": "Lehigh University", "provider_name": "Lehigh University", "provider_type": "university", "funding_type": "full", "monthly_stipend": 0, "total_value": 66810, "description": "Ensures that students with family incomes of less than $75,000 pay no tuition.", "description_ar": "تضمن الجامعة أن الطلاب الذين يقل دخل عائلاتهم عن 75,000 دولار لا يدفعون أي رسوم دراسية.", "url": "https://www2.lehigh.edu/admissions/financial-aid/lehigh-commitment"},
        {"title": "UNH Granite Guarantee", "title_ar": "ضمان الجرانيت من جامعة نيوهامبشير", "country_code": "USA", "university_name": "University of New Hampshire", "provider_name": "UNH", "provider_type": "university", "funding_type": "full", "monthly_stipend": 0, "total_value": 15908, "description": "Covers the cost of tuition for Pell-eligible New Hampshire residents.", "description_ar": "تغطي المنحة تكاليف الرسوم الدراسية بالكامل للطلاب المقيمين في نيوهامبشير والمؤهلين للحصول على منحة Pell الفيدرالية.", "url": "https://www.unh.edu/financialaid/granite-guarantee"},
        {"title": "UNH Presidential Scholarship", "title_ar": "المنحة الرئاسية بجامعة نيوهامبشير", "country_code": "USA", "university_name": "University of New Hampshire", "provider_name": "UNH", "provider_type": "university", "funding_type": "partial", "monthly_stipend": 0, "total_value": 12000, "description": "Merit-based scholarship for high-achieving out-of-state students.", "description_ar": "منحة دراسية قائمة على الجدارة للطلاب المتميزين من خارج الولاية، تصل قيمتها إلى 12,000 دولار سنوياً.", "url": "https://www.unh.edu/admissions/financial-aid/scholarships"}
    ]
    return scholarships

def main():
    data = {"universities": structure_university_data(), "scholarships": structure_scholarship_data()}
    with open('database/seeders/real_data_import.json', 'w', encoding='utf-8') as f:
        json.dump(data, f, ensure_ascii=False, indent=4)
    print("Massive real data update complete.")

if __name__ == "__main__":
    main()
