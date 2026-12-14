<?php

declare(strict_types=1);

namespace App\Services;

class HindiSearchService
{
    /**
     * Common English & Hinglish news/district terms mapped to Hindi equivalents.
     *
     * @var array<string, array<int, string>>
     */
    private const TERM_MAP = [
        // States & Major Cities / Districts (Bihar, Jharkhand & National)
        'bihar' => ['बिहार'],
        'jharkhand' => ['झारखंड'],
        'india' => ['भारत', 'देश'],
        'bharat' => ['भारत'],
        'desh' => ['देश'],
        'delhi' => ['दिल्ली'],
        'up' => ['यूपी', 'उत्तर प्रदेश'],
        'patna' => ['पटना'],
        'gaya' => ['गया'],
        'muzaffarpur' => ['मुजफ्फरपुर'],
        'bhagalpur' => ['भागलपुर'],
        'darbhanga' => ['दरभंगा'],
        'purnia' => ['पूर्णिया'],
        'purnea' => ['पूर्णिया'],
        'begusarai' => ['बेगूसराय'],
        'nalanda' => ['नालंदा'],
        'rajgir' => ['राजगीर'],
        'vaishali' => ['वैशाली'],
        'hajipur' => ['हाजीपुर'],
        'saran' => ['सारण'],
        'chapra' => ['छपरा'],
        'siwan' => ['सीवान'],
        'gopalganj' => ['गोपालगंज'],
        'motihari' => ['मोतिहारी'],
        'bettiah' => ['बेतिया'],
        'sitamarhi' => ['सीतामढ़ी'],
        'madhubani' => ['मधुबनी'],
        'samastipur' => ['समस्तीपुर'],
        'saharsa' => ['सहरसा'],
        'supaul' => ['सुपौल'],
        'madhepura' => ['मधेपुरा'],
        'araria' => ['अररिया'],
        'kishanganj' => ['किशनगंज'],
        'katihar' => ['कटिहार'],
        'munger' => ['मुंगेर'],
        'jamui' => ['जमुई'],
        'khagaria' => ['खगड़िया'],
        'lakhisarai' => ['लखीसराय'],
        'banka' => ['बांका'],
        'nawada' => ['नवादा'],
        'aurangabad' => ['औरंगाबाद'],
        'rohtas' => ['रोहतास'],
        'sasaram' => ['सासाराम'],
        'buxar' => ['बक्सर'],
        'bhojpur' => ['भोजपुर'],
        'ara' => ['आरा'],
        'jehanabad' => ['जहानाबाद'],
        'ranchi' => ['रांची'],
        'dhanbad' => ['धनबाद'],
        'jamshedpur' => ['जमशेदपुर'],
        'bokaro' => ['बोकारो'],
        'deoghar' => ['देवघर'],
        'hazaribagh' => ['हज़ारीबाग'],
        'giridih' => ['गिरिडीह'],
        'dumka' => ['दुमका'],
        'palamu' => ['पलामू'],

        // Categories & Editorial Shows
        'politics' => ['राजनीति', 'सियासी', 'सियासत'],
        'rajniti' => ['राजनीति'],
        'crime' => ['जुर्म', 'अपराध'],
        'jurm' => ['जुर्म'],
        'sports' => ['खेल'],
        'khel' => ['खेल'],
        'career' => ['करियर'],
        'job' => ['करियर', 'भर्ती', 'रोजगार', 'नौकरी'],
        'jobs' => ['करियर', 'भर्ती', 'रोजगार', 'नौकरी'],
        'bharti' => ['भर्ती'],
        'vacancy' => ['भर्ती'],
        'entertainment' => ['मूवी मसाला', 'फिल्म', 'सिनेमा'],
        'movie' => ['मूवी', 'फिल्म'],
        'film' => ['फिल्म'],
        'bhojpuri' => ['भोजपुरी'],
        'religion' => ['धर्म'],
        'dharm' => ['धर्म'],
        'business' => ['कारोबार', 'व्यापार', 'उद्योग'],
        'karobar' => ['कारोबार'],
        'tech' => ['टेक'],
        'auto' => ['ऑटो'],
        'lifestyle' => ['लाइफस्टाइल'],
        'agriculture' => ['कृषि', 'किसान'],
        'kisan' => ['किसान'],
        'krishi' => ['कृषि'],
        'padtal' => ['पड़ताल'],
        'bharatnama' => ['भारतनामा'],
        'panchnama' => ['पंचनामा'],

        // Common News Keywords & Entities
        'metro' => ['मेट्रो'],
        'airport' => ['एयरपोर्ट'],
        'railway' => ['रेलवे'],
        'train' => ['ट्रेन'],
        'station' => ['स्टेशन'],
        'bridge' => ['पुल'],
        'pul' => ['पुल'],
        'ganga' => ['गंगा'],
        'cricket' => ['क्रिकेट'],
        'kabaddi' => ['कबड्डी'],
        'election' => ['चुनाव', 'विधानसभा'],
        'chunav' => ['चुनाव'],
        'vidhansabha' => ['विधानसभा'],
        'nitish' => ['नीतीश'],
        'tejashwi' => ['तेजस्वी'],
        'lalu' => ['लालू'],
        'samrat' => ['सम्राट'],
        'modi' => ['मोदी'],
        'kushwaha' => ['कुशवाहा'],
        'jdu' => ['जदयू', 'JDU'],
        'rjd' => ['राजद', 'RJD'],
        'bjp' => ['भाजपा', 'BJP'],
        'congress' => ['कांग्रेस'],
        'sarkar' => ['सरकार'],
        'government' => ['सरकार'],
        'cabinet' => ['कैबिनेट'],
        'meeting' => ['बैठक', 'मीटिंग'],
        'baithak' => ['बैठक'],
        'police' => ['पुलिस'],
        'cyber' => ['साइबर'],
        'exam' => ['परीक्षा'],
        'pariksha' => ['परीक्षा'],
        'teacher' => ['शिक्षक'],
        'shikshak' => ['शिक्षक'],
        'school' => ['स्कूल'],
        'college' => ['कॉलेज'],
        'university' => ['विश्वविद्यालय'],
        'hospital' => ['अस्पताल'],
        'health' => ['स्वास्थ्य'],
        'weather' => ['मौसम'],
        'mausam' => ['मौसम'],
        'flood' => ['बाढ़'],
        'road' => ['सड़क'],
        'sadak' => ['सड़क'],
        'smart' => ['स्मार्ट'],
        'city' => ['सिटी', 'शहर'],
        'electric' => ['इलेक्ट्रिक'],
        'battery' => ['बैटरी'],
        'coal' => ['कोयला'],
        'khabar' => ['खबर'],
        'news' => ['खबर', 'न्यूज़'],
        'makhana' => ['मखाना'],
        'litchi' => ['लीची'],
    ];

    /**
     * Expand a search query into original + Hindi/Hinglish equivalent terms.
     *
     * @return array<int, string>
     */
    public static function expandTerms(string $query): array
    {
        $clean = trim($query);
        if ($clean === '') {
            return [];
        }

        $terms = [$clean];
        $tokens = preg_split('/\s+/u', $clean, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        foreach ($tokens as $token) {
            $lower = mb_strtolower($token);
            if (mb_strlen($lower) >= 2) {
                $terms[] = $token;
            }

            if (isset(self::TERM_MAP[$lower])) {
                foreach (self::TERM_MAP[$lower] as $mapped) {
                    $terms[] = $mapped;
                }
            } elseif (preg_match('/^[a-z]{3,}$/i', $lower) === 1) {
                $translit = self::romanToDevanagari($lower);
                if ($translit !== '') {
                    $terms[] = $translit;
                }
            }
        }

        return array_values(array_unique(array_filter($terms, fn (string $t): bool => $t !== '')));
    }

    /**
     * Lightweight phonetic Hinglish-to-Devanagari fallback for unseen Roman words.
     */
    public static function romanToDevanagari(string $word): string
    {
        $word = strtolower(trim($word));
        if ($word === '') {
            return '';
        }

        $consonants = [
            'ksh' => 'क्ष', 'gya' => 'ज्ञ', 'shr' => 'श्र',
            'kh' => 'ख', 'gh' => 'घ', 'chh' => 'छ', 'ch' => 'च',
            'jh' => 'झ', 'th' => 'थ', 'dh' => 'ध', 'ph' => 'फ',
            'bh' => 'भ', 'sh' => 'श',
            'k' => 'क', 'g' => 'ग', 'j' => 'ज', 't' => 'त',
            'd' => 'द', 'n' => 'न', 'p' => 'प', 'f' => 'फ',
            'b' => 'ब', 'm' => 'म', 'y' => 'य', 'r' => 'र',
            'l' => 'ल', 'v' => 'व', 'w' => 'व', 's' => 'स',
            'h' => 'ह', 'z' => 'ज़', 'q' => 'क',
        ];

        $vowelsStart = [
            'aa' => 'आ', 'ai' => 'ऐ', 'au' => 'औ', 'ee' => 'ई',
            'oo' => 'ऊ', 'a' => 'अ', 'i' => 'इ', 'u' => 'उ',
            'e' => 'ए', 'o' => 'ओ',
        ];

        $matras = [
            'aa' => 'ा', 'ai' => 'ै', 'au' => 'ौ', 'ee' => 'ी',
            'oo' => 'ू', 'a' => '', 'i' => 'ि', 'u' => 'ु',
            'e' => 'े', 'o' => 'ो',
        ];

        $out = '';
        $len = strlen($word);
        $i = 0;

        while ($i < $len) {
            $matchedConsonant = null;
            foreach ($consonants as $rom => $dev) {
                if (substr($word, $i, strlen($rom)) === $rom) {
                    $matchedConsonant = [$rom, $dev];
                    break;
                }
            }

            if ($matchedConsonant !== null) {
                [$cRom, $cDev] = $matchedConsonant;
                $i += strlen($cRom);

                $matchedMatra = null;
                foreach ($matras as $vRom => $vMatra) {
                    if (substr($word, $i, strlen($vRom)) === $vRom) {
                        $matchedMatra = [$vRom, $vMatra];
                        break;
                    }
                }

                if ($matchedMatra !== null) {
                    $out .= $cDev.$matchedMatra[1];
                    $i += strlen($matchedMatra[0]);
                } else {
                    $out .= $cDev;
                    if ($i < $len && ! str_starts_with(substr($word, $i), 'a')) {
                        // Add halant only between consonant clusters when not at word end
                        $nextIsConsonant = false;
                        foreach ($consonants as $rom => $dev) {
                            if (substr($word, $i, strlen($rom)) === $rom) {
                                $nextIsConsonant = true;
                                break;
                            }
                        }
                        if ($nextIsConsonant && $i + 1 < $len) {
                            $out .= '्';
                        }
                    }
                }

                continue;
            }

            $matchedVowel = null;
            foreach ($vowelsStart as $vRom => $vDev) {
                if (substr($word, $i, strlen($vRom)) === $vRom) {
                    $matchedVowel = [$vRom, $vDev];
                    break;
                }
            }

            if ($matchedVowel !== null) {
                $out .= $matchedVowel[1];
                $i += strlen($matchedVowel[0]);
            } else {
                $i++;
            }
        }

        return $out;
    }
}
