<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Enums\UserRole;
use App\Models\Advertisement;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Inquiry;
use App\Models\JobPosting;
use App\Models\Poll;
use App\Models\SiteSetting;
use App\Models\Tag;
use App\Models\User;
use App\Models\WebStory;
use Illuminate\Database\Seeder;

class NewsPortalSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(StateDistrictSeeder::class);

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@bharatlive.test'],
            [
                'name' => 'राजीव रंजन (Chief Admin)',
                'phone' => '+91 9835011223',
                'password' => 'password',
                'role' => UserRole::Admin,
                'designation' => 'Editor-in-Chief',
                'experience' => '15 Years',
                'district' => 'पटना',
                'bio' => 'बिहार और झारखंड की राजनीति व प्रशासनिक खबरों पर 15 वर्षों का अनुभव।',
                'is_active' => true,
                'application_status' => 'approved',
            ]
        );

        $editor = User::query()->updateOrCreate(
            ['email' => 'editor@bharatlive.test'],
            [
                'name' => 'अंकिता सिंह (Desk Editor)',
                'phone' => '+91 9835022334',
                'password' => 'password',
                'role' => UserRole::Editor,
                'designation' => 'Senior News Editor',
                'experience' => '10 Years',
                'district' => 'रांची',
                'bio' => 'झारखंड और राष्ट्रीय खबरों की संपादकीय प्रमुख।',
                'is_active' => true,
                'application_status' => 'approved',
            ]
        );

        $author = User::query()->updateOrCreate(
            ['email' => 'author@bharatlive.test'],
            [
                'name' => 'सौरभ कुमार (Reporter)',
                'phone' => '+91 9835033445',
                'password' => 'password',
                'role' => UserRole::Author,
                'designation' => 'District Bureau Reporter',
                'experience' => '6 Years',
                'district' => 'मुजफ्फरपुर',
                'bio' => 'उत्तर बिहार से ग्राउंड रिपोर्टिंग और क्राइम बीट कवरेज।',
                'is_active' => true,
                'application_status' => 'approved',
            ]
        );

        $author2 = User::query()->updateOrCreate(
            ['email' => 'priya@bharatlive.test'],
            [
                'name' => 'प्रिया शर्मा (Correspondent)',
                'phone' => '+91 9835044556',
                'password' => 'password',
                'role' => UserRole::Author,
                'designation' => 'Education & Career Desk',
                'experience' => '5 Years',
                'district' => 'पटना',
                'bio' => 'BPSC, शिक्षा, करियर और युवा मुद्दों पर विशेष रिपोर्टिंग।',
                'is_active' => true,
                'application_status' => 'approved',
            ]
        );

        $author3 = User::query()->updateOrCreate(
            ['email' => 'rohit@bharatlive.test'],
            [
                'name' => 'रोहित वर्मा (Bureau Chief)',
                'phone' => '+91 9835055667',
                'password' => 'password',
                'role' => UserRole::Author,
                'designation' => 'Jharkhand Bureau Reporter',
                'experience' => '7 Years',
                'district' => 'धनबाद',
                'bio' => 'कोयलांचल, औद्योगिक और झारखंड राज्य की प्रमुख खबरों का विश्लेषण।',
                'is_active' => true,
                'application_status' => 'approved',
            ]
        );

        $categoriesData = [
            ['name' => 'बिहार', 'name_en' => 'Bihar', 'color' => '#C8102E', 'sort_order' => 1, 'is_featured_nav' => true, 'show_in_sidebar' => false],
            ['name' => 'झारखंड', 'name_en' => 'Jharkhand', 'color' => '#047857', 'sort_order' => 2, 'is_featured_nav' => true, 'show_in_sidebar' => false],
            ['name' => 'देश', 'name_en' => 'National', 'color' => '#1D4ED8', 'sort_order' => 3, 'is_featured_nav' => true, 'show_in_sidebar' => false],
            ['name' => 'राजनीति', 'name_en' => 'Politics', 'color' => '#7C3AED', 'sort_order' => 4, 'is_featured_nav' => true, 'show_in_sidebar' => false],
            ['name' => 'जुर्म', 'name_en' => 'Crime', 'color' => '#B91C1C', 'sort_order' => 5, 'is_featured_nav' => true, 'show_in_sidebar' => false],
            ['name' => 'खेल', 'name_en' => 'Sports', 'color' => '#0369A1', 'sort_order' => 6, 'is_featured_nav' => true, 'show_in_sidebar' => false],
            ['name' => 'करियर', 'name_en' => 'Career', 'color' => '#D97706', 'sort_order' => 7, 'is_featured_nav' => true, 'show_in_sidebar' => false],
            ['name' => 'मूवी मसाला', 'name_en' => 'Entertainment', 'color' => '#DB2777', 'sort_order' => 8, 'is_featured_nav' => true, 'show_in_sidebar' => false],
            // Non-header categories (shown in right-side More Topics on Category pages)
            ['name' => 'धर्म', 'name_en' => 'Religion', 'color' => '#EA580C', 'sort_order' => 9, 'is_featured_nav' => false, 'show_in_sidebar' => true],
            ['name' => 'कारोबार', 'name_en' => 'Business', 'color' => '#0F766E', 'sort_order' => 10, 'is_featured_nav' => false, 'show_in_sidebar' => true],
            ['name' => 'टेक & ऑटो', 'name_en' => 'Tech Auto', 'color' => '#2563EB', 'sort_order' => 11, 'is_featured_nav' => false, 'show_in_sidebar' => true],
            ['name' => 'लाइफस्टाइल', 'name_en' => 'Lifestyle', 'color' => '#9333EA', 'sort_order' => 12, 'is_featured_nav' => false, 'show_in_sidebar' => true],
            ['name' => 'कृषि & ग्रामीण', 'name_en' => 'Agriculture', 'color' => '#15803D', 'sort_order' => 13, 'is_featured_nav' => false, 'show_in_sidebar' => true],
            ['name' => 'पड़ताल', 'name_en' => 'Padtal', 'color' => '#C8102E', 'sort_order' => 14, 'is_featured_nav' => false, 'show_in_sidebar' => true],
            ['name' => 'भारतनामा', 'name_en' => 'Bharatnama', 'color' => '#B45309', 'sort_order' => 15, 'is_featured_nav' => false, 'show_in_sidebar' => true],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name_en']] = Category::query()->updateOrCreate(
                ['slug' => strtolower(str_replace(' ', '-', $cat['name_en']))],
                array_merge($cat, ['is_active' => true])
            );
        }

        $articles = [
            // BIHAR (5)
            [
                'category' => 'Bihar',
                'user' => $admin,
                'title' => 'पटना मेट्रो प्रोजेक्ट में बड़ी तेजी: गांधी मैदान से पीएमसीएच तक अंडरग्राउंड टनल का काम पूरा',
                'excerpt' => 'पटना वासियों के लिए बड़ी खुशखबरी! मेट्रो कॉरिडोर-2 के अंडरग्राउंड सेक्शन में टनल बोरिंग मशीन ने अहम पड़ाव पार कर लिया है।',
                'content' => '<p><strong>पटना।</strong> राजधानी पटना में ट्रैफिक जाम से निजात दिलाने वाले महत्वाकांक्षी पटना मेट्रो प्रोजेक्ट ने एक और बड़ा मील का पत्थर हासिल कर लिया है।</p><h2>गांधी मैदान से पीएमसीएच तक सीधा जुड़ाव</h2><p>दिल्ली मेट्रो रेल कॉरपोरेशन (DMRC) के अधिकारियों के अनुसार, गांधी मैदान से पीएमसीएच और पटना यूनिवर्सिटी के बीच टनल निर्माण कार्य तय समय से पहले पूरा होने की दिशा में है।</p><blockquote>"अगले चरण में ट्रैक बिछाने, वेंटिलेशन और सिग्नलिंग सिस्टम का काम तेज गति से शुरू किया जाएगा।" — मेट्रो परियोजना अधिकारी</blockquote><ul><li>प्राथमिकता कॉरिडोर पर जल्द शुरू होगा ट्रायल रन</li><li>यात्रियों को मिलेगी वातानुकूलित और समयबद्ध सेवा</li><li>स्टेशनों पर मल्टी-मोडल पार्किंग की व्यवस्था</li></ul>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1519501025264-65ba15a82390?auto=format&fit=crop&w=1200&q=80',
                'is_lead' => true,
                'is_breaking' => true,
                'is_featured' => true,
                'views_count' => 28420,
                'video_url' => 'https://www.youtube.com/watch?v=5Q7hvyWk2SI',
            ],
            [
                'category' => 'Bihar',
                'user' => $author,
                'title' => 'दरभंगा एयरपोर्ट पर नया टर्मिनल भवन और नाइट लैंडिंग सिस्टम जल्द, मिथिलांचल को बड़ा तोहफा',
                'excerpt' => 'नागरिक उड्डयन मंत्रालय ने दरभंगा एयरपोर्ट के विस्तार और आधुनिक रनवे लाइटिंग के लिए बजट आवंटित किया है।',
                'content' => '<p><strong>दरभंगा।</strong> उत्तर बिहार की लाइफलाइन बन चुके दरभंगा एयरपोर्ट पर अब कोहरे और रात के समय भी विमानों की आवाजाही सुगम होगी।</p><p>नए टर्मिनल भवन के निर्माण से यात्रियों की क्षमता तीन गुना बढ़ जाएगी और कई नए शहरों के लिए सीधी उड़ानें शुरू हो सकेंगी।</p>',
                'district' => 'दरभंगा',
                'image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'views_count' => 12190,
            ],
            [
                'category' => 'Bihar',
                'user' => $author2,
                'title' => 'भागलपुर में गंगा नदी पर नए फोरलेन पुल का निर्माण तेज, सीमांचल से सीधे जुड़ेगा अंग प्रदेश',
                'excerpt' => 'विक्रमशिला सेतु के समानांतर बन रहे नए पुल से जाम की समस्या खत्म होगी और व्यापार को नई गति मिलेगी।',
                'content' => '<p><strong>भागलपुर।</strong> पूर्वी बिहार में सड़क संपर्क को मजबूत करने के लिए गंगा नदी पर निर्माणाधीन नए फोरलेन पुल का काम तेजी से चल रहा है।</p><p>परियोजना पूरी होने के बाद भागलपुर, बांका, पूर्णिया और कटिहार के बीच आवागमन बेहद आसान हो जाएगा।</p>',
                'district' => 'भागलपुर',
                'image' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 9840,
            ],
            [
                'category' => 'Bihar',
                'user' => $author,
                'title' => 'मुजफ्फरपुर में स्मार्ट ट्रैफिक और ई-रिक्शा रूट प्लान लागू, मुख्य बाजारों में जाम से मिली राहत',
                'excerpt' => 'जिला प्रशासन और ट्रैफिक पुलिस की नई पहल के बाद मोतीझील और सरैयागंज में यातायात व्यवस्था में बड़ा सुधार।',
                'content' => '<p><strong>मुजफ्फरपुर।</strong> शहर को जाम मुक्त बनाने के लिए ट्रैफिक पुलिस ने प्रमुख चौराहों पर सीसीटीवी चालान और वन-वे सिस्टम को सख्ती से लागू किया है।</p>',
                'district' => 'मुजफ्फरपुर',
                'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 7650,
            ],
            [
                'category' => 'Bihar',
                'user' => $admin,
                'title' => 'गया जी में पिंडदान और पर्यटन सुविधाओं का विस्तार, विष्णुपद कॉरिडोर पर काम शुरू',
                'excerpt' => 'अंतरराष्ट्रीय पर्यटन नगरी गया में तीर्थयात्रियों के लिए आधुनिक विश्राम गृह और सुगम मार्ग विकसित किए जा रहे हैं।',
                'content' => '<p><strong>गया।</strong> देश-विदेश से आने वाले लाखों श्रद्धालुओं की सुविधा के लिए विष्णुपद मंदिर क्षेत्र के सौंदर्यीकरण का कार्य तेज़ी से आगे बढ़ रहा है।</p>',
                'district' => 'गया',
                'image' => 'https://images.unsplash.com/photo-1561361513-2d000a50f0dc?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 8910,
            ],

            // JHARKHAND (4)
            [
                'category' => 'Jharkhand',
                'user' => $editor,
                'title' => 'रांची में स्मार्ट सिटी और आईटी पार्क के विस्तार को कैबिनेट की मंजूरी, युवाओं को मिलेंगे नए अवसर',
                'excerpt' => 'झारखंड सरकार ने राजधानी रांची में नए आईटी हब और स्टार्टअप इनक्यूबेशन सेंटर के लिए विशेष पैकेज की घोषणा की है।',
                'content' => '<p><strong>रांची।</strong> झारखंड के युवाओं को राज्य में ही रोजगार उपलब्ध कराने के उद्देश्य से रांची स्मार्ट सिटी क्षेत्र में नए आईटी पार्क के विस्तार को मंजूरी मिल गई है।</p><blockquote>"आईटी सेक्टर में निवेश से स्थानीय इंजीनियरिंग छात्रों को बड़े पैकेज की नौकरियां यहीं मिल सकेंगी।"</blockquote>',
                'district' => 'रांची',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'is_breaking' => true,
                'is_featured' => true,
                'views_count' => 16850,
                'video_url' => 'https://www.youtube.com/watch?v=5Q7hvyWk2SI',
            ],
            [
                'category' => 'Jharkhand',
                'user' => $author3,
                'title' => 'जमशेदपुर में इलेक्ट्रिक वाहन निर्माण और बैटरी प्लांट में 1500 करोड़ का नया निवेश',
                'excerpt' => 'टाटा नगर औद्योगिक क्षेत्र में नए ग्रीन एनर्जी प्लांट से हजारों तकनीकी कर्मचारियों को मिलेगा सीधा रोजगार।',
                'content' => '<p><strong>जमशेदपुर।</strong> इस्पात नगरी जमशेदपुर अब इलेक्ट्रिक मोबिलिटी के बड़े केंद्र के रूप में उभर रही है। नए निवेश से स्थानीय एमएसएमई इकाइयों को भी बड़ा लाभ मिलेगा।</p>',
                'district' => 'जमशेदपुर',
                'image' => 'https://images.unsplash.com/photo-1565043589221-1a6fd9ae45c7?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 11240,
            ],
            [
                'category' => 'Jharkhand',
                'user' => $author3,
                'title' => 'धनबाद रेलवे स्टेशन का होगा वर्ल्ड-क्लास पुनर्विकास, यात्रियों को मिलेंगी एयरपोर्ट जैसी सुविधाएं',
                'excerpt' => 'पूर्वी मध्य रेलवे के प्रमुख जंक्शन धनबाद में नया कॉनकोर्स, फूड कोर्ट और मल्टीलेवल पार्किंग बनाई जाएगी।',
                'content' => '<p><strong>धनबाद।</strong> कोयलांचल के सबसे व्यस्त रेलवे स्टेशन धनबाद के कायाकल्प का मास्टर प्लान तैयार हो चुका है। निर्माण कार्य अगले माह से शुरू होगा।</p>',
                'district' => 'धनबाद',
                'image' => 'https://images.unsplash.com/photo-1474487548417-781cb71495f3?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 9430,
            ],
            [
                'category' => 'Jharkhand',
                'user' => $editor,
                'title' => 'बोकारो स्टील सिटी में नया मेडिकल कॉलेज और सुपर स्पेशलिटी अस्पताल जल्द होगा शुरू',
                'excerpt' => 'बोकारो और आसपास के जिलों के मरीजों को बेहतर इलाज के लिए अब बड़े शहरों का रुख नहीं करना पड़ेगा।',
                'content' => '<p><strong>बोकारो।</strong> स्वास्थ्य सेवाओं को सुदृढ़ करने के लिए बोकारो में अत्याधुनिक चिकित्सा संस्थान की स्थापना का काम अंतिम चरण में है।</p>',
                'district' => 'बोकारो',
                'image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 7890,
            ],

            // POLITICS (3)
            [
                'category' => 'Politics',
                'user' => $admin,
                'title' => 'बिहार विधानसभा सत्र से पहले सियासी हलचल तेज, गठबंधन दलों की अहम बैठक आज',
                'excerpt' => 'आगामी विधानसभा सत्र और विकास योजनाओं को लेकर पटना में सत्ता पक्ष और विपक्ष दोनों ने रणनीति बनानी शुरू कर दी है।',
                'content' => '<p><strong>पटना।</strong> बिहार की राजनीति में आगामी सत्र को लेकर सरगर्मी बढ़ गई है। सभी प्रमुख दलों ने अपने विधायकों की बैठक बुलाई है।</p><p>बैठक में रोजगार, बुनियादी ढांचे, बाढ़ नियंत्रण और किसानों से जुड़े मुद्दों को प्रमुखता से उठाने पर चर्चा हुई।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?auto=format&fit=crop&w=1200&q=80',
                'is_breaking' => true,
                'is_featured' => true,
                'views_count' => 21210,
            ],
            [
                'category' => 'Politics',
                'user' => $editor,
                'title' => 'झारखंड में पंचायत सशक्तिकरण और ग्रामीण सड़क योजना पर सर्वदलीय विमर्श',
                'excerpt' => 'ग्रामीण क्षेत्रों में विकास कार्यों की रफ्तार बढ़ाने के लिए जनप्रतिनिधियों ने दिए अहम सुझाव।',
                'content' => '<p><strong>रांची।</strong> विधानसभा सभागार में आयोजित बैठक में ग्रामीण विकास और स्थानीय निकायों के वित्तीय अधिकारों पर विस्तार से चर्चा हुई।</p>',
                'district' => 'रांची',
                'image' => 'https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 8340,
            ],
            [
                'category' => 'Politics',
                'user' => $admin,
                'title' => 'कोसी और सीमांचल के विकास के लिए विशेष पैकेज की मांग, सांसदों ने सौंपा ज्ञापन',
                'excerpt' => 'बाढ़ के स्थायी समाधान और कृषि आधारित उद्योगों की स्थापना को लेकर दिल्ली में अहम मुलाकात।',
                'content' => '<p><strong>पूर्णिया।</strong> सीमांचल क्षेत्र के जनप्रतिनिधियों ने मक्का प्रोसेसिंग यूनिट और तटबंधों के पक्कीकरण की मांग प्रमुखता से रखी है।</p>',
                'district' => 'पूर्णिया',
                'image' => 'https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 6920,
            ],

            // CRIME (3)
            [
                'category' => 'Crime',
                'user' => $author,
                'title' => 'मुजफ्फरपुर पुलिस की बड़ी कार्रवाई: हाईवे लूट गिरोह के 4 शातिर अपराधी हथियार समेत गिरफ्तार',
                'excerpt' => 'गुप्त सूचना के आधार पर विशेष टीम ने छापेमारी कर अंतरजिला गिरोह का भंडाफोड़ किया, लूटी गई बाइक और मोबाइल बरामद।',
                'content' => '<p><strong>मुजफ्फरपुर।</strong> जिले में अपराध नियंत्रण को लेकर पुलिस को बड़ी सफलता मिली है। एसएसपी के निर्देश पर गठित विशेष टीम ने एनएच-28 के पास घेराबंदी कर चार बदमाशों को दबोच लिया।</p>',
                'district' => 'मुजफ्फरपुर',
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => true,
                'views_count' => 14640,
            ],
            [
                'category' => 'Crime',
                'user' => $author,
                'title' => 'पटना में साइबर ठगी गैंग का भंडाफोड़: फर्जी कॉल सेंटर से 6 आरोपी पकड़े गए, 40 सिम कार्ड जब्त',
                'excerpt' => 'केवाईसी अपडेट के नाम पर लोगों से ठगी करने वाले गिरोह पर आर्थिक अपराध इकाई (EOU) ने कसा शिकंजा।',
                'content' => '<p><strong>पटना।</strong> साइबर पुलिस ने कंकड़बाग इलाके में एक किराए के मकान से चल रहे फर्जी कॉल सेंटर का पर्दाफाश किया है।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 13200,
            ],
            [
                'category' => 'Crime',
                'user' => $author3,
                'title' => 'धनबाद में अवैध कोयला तस्करी के खिलाफ सीआईएसएफ और पुलिस की संयुक्त छापेमारी',
                'excerpt' => 'झरिया और कतरास क्षेत्र से कई टन अवैध कोयला और परिवहन में लगे वाहन जब्त किए गए।',
                'content' => '<p><strong>धनबाद।</strong> कोयलांचल में अवैध खनन और परिवहन रोकने के लिए प्रशासन ने सख्त अभियान चलाया है।</p>',
                'district' => 'धनबाद',
                'image' => 'https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 7410,
            ],

            // CAREER (3)
            [
                'category' => 'Career',
                'user' => $author2,
                'title' => 'BPSC और बिहार शिक्षक भर्ती परीक्षा की नई तिथियों का ऐलान, अभ्यर्थियों के लिए महत्वपूर्ण गाइडलाइन जारी',
                'excerpt' => 'बिहार लोक सेवा आयोग ने आगामी परीक्षाओं का संशोधित कैलेंडर जारी कर दिया है। एडमिट कार्ड परीक्षा से एक सप्ताह पहले डाउनलोड होंगे।',
                'content' => '<p><strong>पटना।</strong> सरकारी नौकरी की तैयारी कर रहे लाखों अभ्यर्थियों के लिए बड़ी खबर है। आयोग ने आधिकारिक पोर्टल पर परीक्षा कैलेंडर और दिशानिर्देश अपलोड कर दिए हैं।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => true,
                'is_breaking' => true,
                'views_count' => 23900,
            ],
            [
                'category' => 'Career',
                'user' => $author2,
                'title' => 'JPSC सिविल सेवा मुख्य परीक्षा के लिए ऑनलाइन आवेदन शुरू, जानें पात्रता और अंतिम तिथि',
                'excerpt' => 'झारखंड लोक सेवा आयोग ने प्रशासनिक सेवा के विभिन्न पदों के लिए विस्तृत नोटिफिकेशन जारी कर दिया है।',
                'content' => '<p><strong>रांची।</strong> झारखंड प्रशासनिक सेवा में जाने का सपना देख रहे युवाओं के लिए सुनहरा अवसर है। अभ्यर्थी आयोग की वेबसाइट पर जाकर आवेदन कर सकते हैं।</p>',
                'district' => 'रांची',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 11500,
            ],
            [
                'category' => 'Career',
                'user' => $author2,
                'title' => 'IIT पटना और NIT जमशेदपुर में प्लेसमेंट का नया रिकॉर्ड, टेक कंपनियों ने दिए शानदार पैकेज',
                'excerpt' => 'कैंपस प्लेसमेंट के पहले चरण में आर्टिफिशियल इंटेलिजेंस और डेटा साइंस के छात्रों की सबसे ज्यादा मांग रही।',
                'content' => '<p><strong>पटना।</strong> बिहार और झारखंड के प्रमुख तकनीकी संस्थानों में इस साल प्लेसमेंट सीजन बेहद शानदार रहा है।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 8760,
            ],

            // SPORTS (3)
            [
                'category' => 'Sports',
                'user' => $editor,
                'title' => 'राजगीर इंटरनेशनल क्रिकेट स्टेडियम में रणजी ट्रॉफी मुकाबले की तैयारी पूरी, खिलाड़ियों ने किया अभ्यास',
                'excerpt' => 'बिहार में खेल संस्कृति को नया आयाम देने वाले राजगीर स्टेडियम में पहली बार बड़े घरेलू टूर्नामेंट का रोमांच देखने को मिलेगा।',
                'content' => '<p><strong>राजगीर।</strong> नालंदा जिले के राजगीर में नवनिर्मित अंतरराष्ट्रीय क्रिकेट स्टेडियम में आगामी घरेलू सीजन के मैचों को लेकर खिलाड़ियों में जबरदस्त उत्साह है।</p>',
                'district' => 'गया',
                'image' => 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 10320,
                'video_url' => 'https://www.youtube.com/watch?v=5Q7hvyWk2SI',
            ],
            [
                'category' => 'Sports',
                'user' => $editor,
                'title' => 'रांची के JSCA स्टेडियम में अंतरराष्ट्रीय टी-20 मुकाबले के लिए टिकटों की बिक्री शुरू',
                'excerpt' => 'क्रिकेट प्रेमियों में जबरदस्त क्रेज, ऑनलाइन बुकिंग खुलते ही पहले दिन हजारों टिकट बिके।',
                'content' => '<p><strong>रांची।</strong> महेंद्र सिंह धोनी के शहर रांची में एक बार फिर अंतरराष्ट्रीय क्रिकेट का रोमांच लौटने जा रहा है।</p>',
                'district' => 'रांची',
                'image' => 'https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 12450,
            ],
            [
                'category' => 'Sports',
                'user' => $author,
                'title' => 'बिहार की बेटियों ने राष्ट्रीय कबड्डी चैंपियनशिप में जीता स्वर्ण पदक, पटना लौटने पर भव्य स्वागत',
                'excerpt' => 'फाइनल मुकाबले में शानदार प्रदर्शन कर बिहार की टीम ने लगातार दूसरी बार खिताब अपने नाम किया।',
                'content' => '<p><strong>पटना।</strong> राज्य की महिला कबड्डी टीम ने राष्ट्रीय स्तर पर बिहार का मान बढ़ाया है। खेल विभाग ने खिलाड़ियों को सम्मानित करने की घोषणा की।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 7120,
            ],
            [
                'category' => 'Sports',
                'user' => $editor,
                'title' => 'मुजफ्फरपुर में राज्य स्तरीय बैडमिंटन और एथलेटिक्स मीट का आगाज, 38 जिलों के खिलाड़ी शामिल',
                'excerpt' => 'खेल विभाग की ओर से आयोजित तीन दिवसीय टूर्नामेंट में अंडर-19 और सीनियर वर्ग के मुकाबले खेले जाएंगे।',
                'content' => '<p><strong>मुजफ्फरपुर।</strong> जिला खेल परिसर में युवा खिलाड़ियों ने शानदार प्रदर्शन के साथ प्रतियोगिता का शुभारंभ किया।</p>',
                'district' => 'मुजफ्फरपुर',
                'image' => 'https://images.unsplash.com/photo-1526676037777-05a232554f77?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 5490,
            ],

            // TECH & AUTO, LIFESTYLE, AGRICULTURE (Non-Header Categories)
            [
                'category' => 'Tech Auto',
                'user' => $author2,
                'title' => 'पटना और रांची में 5G नेटवर्क विस्तार के साथ बढ़ी इलेक्ट्रिक स्कूटर की मांग, नए चार्जिंग स्टेशन खुले',
                'excerpt' => 'शहरी युवाओं के बीच ईवी और स्मार्ट गैजेट्स का क्रेज लगातार बढ़ रहा है।',
                'content' => '<p><strong>पटना।</strong> प्रमुख चौराहों और मॉल में फास्ट ईवी चार्जिंग पॉइंट्स स्थापित किए गए हैं।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 6340,
            ],
            [
                'category' => 'Lifestyle',
                'user' => $author2,
                'title' => 'सर्दियों में सेहत और फिटनेस का रखें खास ख्याल: आयुर्वेद विशेषज्ञों ने बताए इम्यूनिटी बढ़ाने के उपाय',
                'excerpt' => 'मौसमी बदलाव के बीच खान-पान और सुबह की सैर से बीमारियों से बचाव संभव है।',
                'content' => '<p><strong>पटना।</strong> बदलते मौसम में तुलसी, अदरक और गुनगुने पानी का सेवन शरीर को स्वस्थ रखता है।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 5180,
            ],
            [
                'category' => 'Agriculture',
                'user' => $author,
                'title' => 'बिहार में रबी फसल और ड्रोन से नैनो यूरिया छिड़काव पर किसानों को मिलेगी 50% सब्सिडी',
                'excerpt' => 'कृषि विभाग की नई योजना से छोटे किसानों की लागत घटेगी और पैदावार में बढ़ोतरी होगी।',
                'content' => '<p><strong>पूर्णिया।</strong> आधुनिक कृषि तकनीक को अपनाने के लिए प्रखंड स्तर पर किसान चौपाल आयोजित की जा रही है।</p>',
                'district' => 'पूर्णिया',
                'image' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 6810,
            ],

            // NATIONAL (2)
            [
                'category' => 'National',
                'user' => $admin,
                'title' => 'पूर्वी भारत के लिए नई वंदे भारत स्लीपर ट्रेन का ट्रायल सफल, पटना-दिल्ली सफर होगा और आसान',
                'excerpt' => 'रेलवे ने आधुनिक सुविधाओं से लैस वंदे भारत स्लीपर के संचालन की रूपरेखा तैयार कर ली है।',
                'content' => '<p><strong>नई दिल्ली।</strong> भारतीय रेलवे यात्रियों की सुविधा के लिए लगातार नेटवर्क का आधुनिकीकरण कर रहा है। पटना और दिल्ली के बीच हाई-स्पीड स्लीपर ट्रेन से यात्रा का समय काफी कम हो जाएगा।</p>',
                'district' => 'भागलपुर',
                'image' => 'https://images.unsplash.com/photo-1532105956626-9569c03602f6?auto=format&fit=crop&w=1200&q=80',
                'is_breaking' => true,
                'views_count' => 15450,
            ],
            [
                'category' => 'National',
                'user' => $admin,
                'title' => 'डिजिटल इंडिया और यूपीआई ने बनाया नया विश्व रिकॉर्ड, छोटे शहरों में डिजिटल पेमेंट 45% बढ़ा',
                'excerpt' => 'टियर-2 और टियर-3 शहरों के छोटे दुकानदार और ग्राहक अब तेजी से कैशलेस लेनदेन अपना रहे हैं।',
                'content' => '<p><strong>नई दिल्ली।</strong> देश में डिजिटल भुगतान प्रणाली ने ग्रामीण और अर्ध-शहरी अर्थव्यवस्था को नई पारदर्शिता और रफ्तार दी है।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 6890,
            ],

            // ENTERTAINMENT (3)
            [
                'category' => 'Entertainment',
                'user' => $author,
                'title' => 'भोजपुरी सिनेमा और बिहार के लोक कलाकारों को मिला राष्ट्रीय मंच, पटना फिल्म फेस्टिवल में उमड़ी भीड़',
                'excerpt' => 'तीन दिवसीय क्षेत्रीय फिल्म महोत्सव में बिहार और झारखंड की कई चर्चित फिल्मों की स्क्रीनिंग की गई।',
                'content' => '<p><strong>पटना।</strong> क्षेत्रीय सिनेमा को बढ़ावा देने के लिए आयोजित फिल्म महोत्सव में नामचीन निर्देशकों और कलाकारों ने हिस्सा लिया।</p>',
                'district' => 'दरभंगा',
                'image' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 8120,
                'video_url' => 'https://www.youtube.com/watch?v=5Q7hvyWk2SI',
            ],
            [
                'category' => 'Entertainment',
                'user' => $author2,
                'title' => 'झारखंड की प्राकृतिक वादियों में शुरू हुई नई हिंदी वेब सीरीज की शूटिंग, स्थानीय कलाकारों को मिला मौका',
                'excerpt' => 'नेतरहाट और पतरातू वैली की खूबसूरत लोकेशन अब फिल्म निर्माताओं की पहली पसंद बन रही हैं।',
                'content' => '<p><strong>रांची।</strong> झारखंड फिल्म नीति के तहत सब्सिडी मिलने से बॉलीवुड और ओटीटी प्रोजेक्ट्स की शूटिंग राज्य में तेजी से बढ़ी है।</p>',
                'district' => 'रांची',
                'image' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 6450,
            ],

            // RELIGION & BUSINESS (2)
            [
                'category' => 'Religion',
                'user' => $editor,
                'title' => 'बाबा वैद्यनाथ धाम देवघर में श्रावणी मेला की तैयारियों की समीक्षा, श्रद्धालुओं के लिए ऑनलाइन पास सुविधा',
                'excerpt' => 'कांवरिया पथ पर पेयजल, चिकित्सा और सुरक्षा व्यवस्था को लेकर प्रशासन ने जारी किए निर्देश।',
                'content' => '<p><strong>रांची।</strong> देवघर में लाखों शिवभक्तों की सुगम जलार्पण व्यवस्था के लिए आधुनिक कतार प्रबंधन प्रणाली लागू की जाएगी।</p>',
                'district' => 'रांची',
                'image' => 'https://images.unsplash.com/photo-1545126178-862cdb469409?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 9310,
            ],
            [
                'category' => 'Business',
                'user' => $admin,
                'title' => 'बिहार में मखाना और लीची प्रोसेसिंग स्टार्टअप्स को मिलेगा 50 लाख तक का सीड फंड, एक्सपोर्ट में उछाल',
                'excerpt' => 'मिथिलांचल के मखाना की अंतरराष्ट्रीय बाजारों में मांग बढ़ने से किसानों और उद्यमियों की आय में बड़ा इजाफा।',
                'content' => '<p><strong>दरभंगा।</strong> जीआई टैग मिलने के बाद मिथिला मखाना अब यूरोप और अमेरिका के सुपरमार्केट तक पहुंच रहा है।</p>',
                'district' => 'दरभंगा',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 7940,
            ],

            // BHARAT LIVE SIGNATURE SHOWS: PADTAL, BHARATNAMA, INSIDE STORY (6)
            [
                'category' => 'Padtal',
                'user' => $admin,
                'title' => 'पड़ताल: बिहार की सियासत में JDU और संगठन नेतृत्व को लेकर बड़ी हलचल, दिल्ली से पटना तक बैठकों का दौर',
                'excerpt' => 'पार्टी की राष्ट्रीय कार्यकारिणी व अहम बैठक से ठीक पहले आंतरिक समीकरणों में बड़ा बदलाव देखने को मिल रहा है।',
                'content' => '<p><strong>पटना।</strong> भारत लाइव की विशेष पड़ताल में सामने आया है कि जदयू के शीर्ष नेतृत्व और संगठन के बीच आगामी चुनावों की रणनीति को लेकर गहन मंथन चल रहा है।</p><blockquote>"संगठन में नए चेहरों को जिम्मेदारी देने और सामाजिक समीकरणों को मजबूत करने पर अंतिम मुहर जल्द लगेगी।"</blockquote>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => true,
                'is_breaking' => true,
                'views_count' => 24800,
                'video_url' => 'https://www.youtube.com/watch?v=1Lz6p_sXsRY',
            ],
            [
                'category' => 'Bharatnama',
                'user' => $admin,
                'title' => 'भारतनामा विश्लेषण: बदलते राजनीतिक समीकरणों में 2029 की सियासी बिसात पर बड़े दलों की नई रणनीति',
                'excerpt' => 'देश और हिंदी पट्टी के राज्यों में गठबंधन धर्म, नेतृत्व परिवर्तन और चुनावी एजेंडे का भारत लाइव विशेष विश्लेषण।',
                'content' => '<p><strong>पटना / नई दिल्ली।</strong> भारतनामा में वरिष्ठ संपादकीय टीम ने पिछले 24 घंटों के सियासी घटनाक्रम और आगामी चुनावों पर इसके असर का विस्तृत विश्लेषण किया है।</p><ul><li>बिहार व यूपी के क्षेत्रीय दलों के बीच नया समन्वय</li><li>युवा और अतिपिछड़ा वोट बैंक साधने की कवायद</li><li>संगठनात्मक बदलाव से संभावित असर</li></ul>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => true,
                'views_count' => 19340,
                'video_url' => 'https://www.youtube.com/watch?v=6CGiBj6iiTI',
            ],
            [
                'category' => 'Politics',
                'user' => $author,
                'title' => 'इंसाइड स्टोरी: JDU की कमान और उत्तराधिकार की चर्चाओं के बीच पटना से दिल्ली तक बढ़ा सियासी पारा',
                'excerpt' => 'घोषणा से पहले अटकलों पर विराम या नया यू-टर्न? जानिए बिहार के सियासी गलियारों की पूरी इनसाइड स्टोरी।',
                'content' => '<p><strong>पटना।</strong> मुख्यमंत्री आवास से लेकर पार्टी कार्यालय तक दिनभर सरगर्मी बनी रही। वरिष्ठ नेताओं ने बंद कमरे में आगामी कार्ययोजना पर चर्चा की।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 17620,
                'video_url' => 'https://www.youtube.com/watch?v=RqeiUoB07SM',
            ],
            [
                'category' => 'Padtal',
                'user' => $author,
                'title' => 'Big Breaking: पटना में सामाजिक सम्मेलन से पहले प्रमुख राजनीतिक दलों में हलचल, नए ऐलान की तैयारी',
                'excerpt' => 'बिहार में जातीय और सामाजिक समीकरणों को मजबूत करने के लिए सभी प्रमुख मोर्चों ने झोंकी ताकत।',
                'content' => '<p><strong>पटना।</strong> बापू सभागार और मिलर हाई स्कूल मैदान में होने वाले आगामी आयोजनों को लेकर राजनीतिक दलों ने तैयारियां तेज कर दी हैं।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 15280,
                'video_url' => 'https://www.youtube.com/watch?v=r2YM4I_y-vE',
            ],
            [
                'category' => 'Bharatnama',
                'user' => $editor,
                'title' => 'UP-बिहार चुनाव विश्लेषण: गठबंधन की शर्तों पर आर-पार, क्षेत्रीय दलों के सामने सीट बंटवारे की बड़ी चुनौती',
                'excerpt' => 'बिहार के सियासी अनुभवों के बाद उत्तर प्रदेश और आगामी विधानसभा चुनावों के लिए दलों ने तय की नई लक्ष्मण रेखा।',
                'content' => '<p><strong>लखनऊ / पटना।</strong> हिंदी पट्टी की राजनीति में गठबंधन दलों के बीच सम्मानजनक सीट हिस्सेदारी को लेकर नए सिरे से बातचीत शुरू हो गई है।</p>',
                'district' => 'पटना',
                'image' => 'https://images.unsplash.com/photo-1555848962-6e79363ec58f?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 13890,
                'video_url' => 'https://www.youtube.com/watch?v=_MtQ-EhYLd4',
            ],
            [
                'category' => 'Padtal',
                'user' => $author3,
                'title' => 'पड़ताल स्पेशल: बिहार के सियासी गलियारों में नए समीकरण की अटकलें, प्रमुख नेताओं के बयानों से बढ़ी चर्चा',
                'excerpt' => 'आगामी चुनावों से पहले विपक्ष और सत्ता पक्ष के बीच जारी राजनीतिक वार-पलटवार की तथ्यपरक पड़ताल।',
                'content' => '<p><strong>पटना।</strong> महागठबंधन और एनडीए दोनों खेमों में रणनीतिक बैठकों का सिलसिला जारी है, जिस पर भारत लाइव की टीम लगातार नजर बनाए हुए है।</p>',
                'district' => 'गया',
                'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1200&q=80',
                'views_count' => 16450,
                'video_url' => 'https://www.youtube.com/watch?v=aElQunZrhds',
            ],
        ];

        $leadArticle = null;

        foreach ($articles as $index => $item) {
            $article = Article::query()->updateOrCreate(
                ['title' => $item['title']],
                [
                    'user_id' => $item['user']->id,
                    'category_id' => $categories[$item['category']]->id,
                    'approved_by' => $admin->id,
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'featured_image' => $item['image'],
                    'district' => $item['district'],
                    'video_url' => $item['video_url'] ?? null,
                    'audio_url' => $item['audio_url'] ?? null,
                    'status' => ArticleStatus::Published,
                    'is_lead' => $item['is_lead'] ?? false,
                    'is_breaking' => $item['is_breaking'] ?? false,
                    'is_featured' => $item['is_featured'] ?? false,
                    'views_count' => $item['views_count'],
                    'reactions_like' => rand(15, 120),
                    'reactions_love' => rand(10, 85),
                    'reactions_wow' => rand(5, 45),
                    'reading_time' => 3,
                    'published_at' => now()->subMinutes(($index + 1) * 28),
                ]
            );

            if ($index === 0) {
                $leadArticle = $article;
            }

            $tag = Tag::query()->firstOrCreate(
                ['name' => $item['district']],
                ['slug' => (new Tag())->generateUniqueSlug($item['district'])]
            );
            $article->tags()->syncWithoutDetaching([$tag->id]);
        }

        // Pending Review Articles for Admin/Editor Queue
        $pendingArticles = [
            [
                'user' => $author,
                'category' => 'Jharkhand',
                'title' => 'धनबाद कोयलांचल में पर्यावरण संरक्षण के लिए विशेष अभियान शुरू, छात्रों ने लगाए 5000 पौधे',
                'district' => 'धनबाद',
            ],
            [
                'user' => $author2,
                'category' => 'Career',
                'title' => 'बिहार पॉलिटेक्निक और पैरामेडिकल काउंसलिंग की दूसरी मेरिट लिस्ट जारी, कॉलेज अलॉटमेंट शुरू',
                'district' => 'पटना',
            ],
            [
                'user' => $author3,
                'category' => 'Business',
                'title' => 'जमशेदपुर में एमएसएमई एक्सपो का भव्य आगाज, 120 स्थानीय उद्योगों ने लगाए स्टॉल',
                'district' => 'जमशेदपुर',
            ],
        ];

        foreach ($pendingArticles as $p) {
            Article::query()->updateOrCreate(
                ['title' => $p['title']],
                [
                    'user_id' => $p['user']->id,
                    'category_id' => $categories[$p['category']]->id,
                    'excerpt' => 'स्थानीय स्तर पर बड़े बदलाव और जनहित से जुड़ी ताज़ा ग्राउंड रिपोर्ट।',
                    'content' => '<p><strong>'.$p['district'].'।</strong> '.$p['title'].' — विस्तृत रिपोर्ट संपादकीय स्वीकृति के लिए भेजी गई है।</p>',
                    'district' => $p['district'],
                    'status' => ArticleStatus::PendingReview,
                    'reading_time' => 2,
                ]
            );
        }

        // Sample Approved Comments on Lead Story
        if ($leadArticle !== null && ! $leadArticle->comments()->exists()) {
            Comment::query()->create([
                'article_id' => $leadArticle->id,
                'author_name' => 'अमित कुमार, पटना',
                'body' => 'पटना मेट्रो शुरू होने से अशोक राजपथ और गांधी मैदान का जाम काफी कम होगा। बहुत अच्छी खबर!',
                'is_approved' => true,
            ]);
            Comment::query()->create([
                'article_id' => $leadArticle->id,
                'author_name' => 'नेहा वर्मा, कंकड़बाग',
                'body' => 'उम्मीद है कि पहले चरण का संचालन जल्द से जल्द आम लोगों के लिए शुरू हो जाएगा।',
                'is_approved' => true,
            ]);
            Comment::query()->create([
                'article_id' => $leadArticle->id,
                'author_name' => 'रमेश सिंह',
                'body' => 'बहुत बढ़िया ग्राउंड रिपोर्ट!',
                'is_approved' => false,
            ]);
        }

        // Advertisements
        Advertisement::query()->updateOrCreate(
            ['title' => 'Bharat Live Digital Partner'],
            [
                'slot' => 'sidebar_top',
                'image_url' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=600&q=80',
                'target_url' => 'https://www.bharatlive.co.in/',
                'is_active' => true,
            ]
        );

        Advertisement::query()->updateOrCreate(
            ['title' => 'Bihar Education & Career Summit'],
            [
                'slot' => 'header_banner',
                'image_url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1400&q=80',
                'target_url' => 'https://www.bharatlive.co.in/',
                'is_active' => true,
            ]
        );

        // Pending Reporter Applications for Admin Approval Demo
        User::query()->updateOrCreate(
            ['email' => 'applicant@bharatlive.test'],
            [
                'name' => 'विकास झा (Applicant)',
                'phone' => '+91 9876501234',
                'password' => 'password',
                'role' => UserRole::Author,
                'designation' => 'District Reporter',
                'experience' => '4 Years in Regional Print & Digital',
                'district' => 'दरभंगा',
                'bio' => 'दरभंगा और मिथिलांचल की राजनीतिक व सामाजिक खबरों की ग्राउंड रिपोर्टिंग।',
                'is_active' => false,
                'application_status' => 'pending',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'deepak.reporter@bharatlive.test'],
            [
                'name' => 'दीपक मिश्रा (Applicant)',
                'phone' => '+91 9876509988',
                'password' => 'password',
                'role' => UserRole::Author,
                'designation' => 'Crime & Court Reporter',
                'experience' => '3 Years',
                'district' => 'गया',
                'bio' => 'गया और मगध प्रमंडल से क्राइम व कोर्ट कवरेज।',
                'is_active' => false,
                'application_status' => 'pending',
            ]
        );

        // Web Stories (6)
        $stories = [
            [
                'title' => 'पटना मरीन ड्राइव का नया रूप: शाम होते ही उमड़ रही भीड़',
                'category_label' => 'बिहार',
                'cover_image' => 'https://images.unsplash.com/photo-1519501025264-65ba15a82390?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'title' => 'रांची के प्रमुख झरने और मानसून पर्यटन स्थलों की झलक',
                'category_label' => 'झारखंड',
                'cover_image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'title' => 'बिहार शिक्षक भर्ती परीक्षा की तैयारी के 5 स्मार्ट टिप्स',
                'category_label' => 'करियर',
                'cover_image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'title' => 'राजगीर इंटरनेशनल क्रिकेट स्टेडियम की खास तस्वीरें',
                'category_label' => 'खेल',
                'cover_image' => 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'title' => 'मिथिला मखाना: खेत से लेकर ग्लोबल मार्केट तक का सफर',
                'category_label' => 'कारोबार',
                'cover_image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'title' => 'पटना फिल्म फेस्टिवल में सितारों और लोक कलाकारों का संगम',
                'category_label' => 'मूवी मसाला',
                'cover_image' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=700&q=80',
            ],
        ];

        foreach ($stories as $st) {
            WebStory::query()->updateOrCreate(
                ['title' => $st['title']],
                [
                    'user_id' => $admin->id,
                    'category_label' => $st['category_label'],
                    'cover_image' => $st['cover_image'],
                    'slides' => [
                        [
                            'image' => $st['cover_image'],
                            'heading' => $st['title'],
                            'caption' => 'Bharat Live (पड़ताल व पंचनामा स्पेशल) — ग्राउंड से सीधी तस्वीरें और मुख्य तथ्य।',
                        ],
                    ],
                    'is_active' => true,
                ]
            );
        }

        // Active Opinion Poll
        if (! Poll::query()->exists()) {
            $poll = Poll::query()->create([
                'question' => 'क्या पटना मेट्रो शुरू होने से शहर के ट्रैफिक जाम में बड़ी राहत मिलेगी?',
                'is_active' => true,
            ]);
            $poll->options()->createMany([
                ['label' => 'हाँ, बिल्कुल बड़ी राहत मिलेगी', 'votes_count' => 142],
                ['label' => 'आंशिक सुधार होगा', 'votes_count' => 48],
                ['label' => 'कह नहीं सकते', 'votes_count' => 19],
            ]);
        }

        SiteSetting::setValue('live_tv_url', 'https://www.youtube.com/embed/5Q7hvyWk2SI');

        // Sample Job Openings & Inquiries
        JobPosting::query()->updateOrCreate(
            ['title' => 'Senior Political & Ground Correspondent'],
            [
                'department' => 'Editorial',
                'location' => 'पटना, बिहार',
                'employment_type' => 'Full-time',
                'experience_required' => '3-5 Years',
                'salary_range' => '₹35,000 - ₹50,000 / month',
                'description' => 'बिहार विधानसभा, राजनीतिक गलियारों और प्रमुख सरकारी नीतियों पर तेज़ व सटीक ग्राउंड रिपोर्टिंग।',
                'is_active' => true,
            ]
        );

        JobPosting::query()->updateOrCreate(
            ['title' => 'News Video Editor & Reels Producer'],
            [
                'department' => 'Broadcast & Digital',
                'location' => 'रांची, झारखंड',
                'employment_type' => 'Full-time',
                'experience_required' => '1-3 Years',
                'salary_range' => '₹22,000 - ₹32,000 / month',
                'description' => 'Premiere Pro और After Effects में न्यूज़ बुलेटिन, यूट्यूब शॉर्ट्स और ग्राउंड रिपोर्ट एडिटिंग।',
                'is_active' => true,
            ]
        );

        if (! Inquiry::query()->exists()) {
            Inquiry::query()->create([
                'type' => 'contact',
                'name' => 'अंकित तिवारी',
                'email' => 'ankit@example.com',
                'phone' => '+91 9835099887',
                'subject' => 'प्रेस विज्ञप्ति और स्थानीय कार्यक्रम कवरेज',
                'message' => 'पटना विश्वविद्यालय में आगामी सेमिनार के कवरेज हेतु संपादकीय टीम से संपर्क करना चाहते हैं।',
                'status' => 'new',
            ]);

            Inquiry::query()->create([
                'type' => 'advertise',
                'name' => 'रोहन गुप्ता',
                'company_name' => 'Patna Tech Academy',
                'email' => 'ads@patnatech.example.com',
                'phone' => '+91 9934011223',
                'ad_slot' => 'Header Banner',
                'budget' => '₹45,000 / month',
                'subject' => 'Advertisement Inquiry: Header Banner',
                'message' => 'नए शैक्षणिक सत्र के लिए 3 महीने का हेडर बैनर विज्ञापन स्लॉट बुक करना चाहते हैं।',
                'status' => 'new',
            ]);
        }
    }
}
