<?php
declare(strict_types=1);

/**
 * Client-facing middleman / referral helpers for Professional Services preview.
 * End clients seek professionals; iComply connects; practices receive the lead.
 * POA only. No website-design / marketing agency for firms framing. No ops/scaffold in body.
 */

function ps_vertical_group(string $slug): string
{
    $slug = strtolower($slug);
    $map = [
        'solicitors' => 'legal', 'solicitors-lawyers' => 'legal', 'barristers' => 'legal',
        'conveyancers' => 'legal', 'notaries' => 'legal', 'wills-probate' => 'legal',
        'mediators' => 'legal', 'immigration-advisors' => 'legal', 'patent-attorneys' => 'legal',
        'chambers' => 'legal', 'legal-practice' => 'legal', 'licensed-conveyancer' => 'legal',
        'private-healthcare' => 'healthcare', 'private-healthcare-gps' => 'healthcare',
        'private-gps' => 'healthcare', 'private-dentists' => 'healthcare',
        'physiotherapists' => 'healthcare', 'physiotherapy' => 'healthcare',
        'osteopaths' => 'healthcare', 'chiropractors' => 'healthcare', 'podiatrists' => 'healthcare',
        'audiologists' => 'healthcare', 'opticians' => 'healthcare', 'clinic' => 'healthcare',
        'dentist' => 'healthcare', 'physiotherapist' => 'healthcare', 'osteopath' => 'healthcare',
        'chiropractor' => 'healthcare',
        'accountants' => 'accountancy', 'bookkeeping' => 'accountancy', 'bookkeepers' => 'accountancy',
        'tax-advisors' => 'accountancy', 'accountancy-firm' => 'accountancy', 'accountant' => 'accountancy',
        'bookkeeper' => 'accountancy', 'bookkeeping-service' => 'accountancy',
        'chartered-accountant' => 'accountancy',
        'financial-advisors' => 'finance', 'financial-planners' => 'finance',
        'mortgage-advisors' => 'finance', 'wealth-management' => 'finance',
        'financial-adviser' => 'finance', 'financial-planner' => 'finance',
        'financial-planning-firm' => 'finance', 'ifa' => 'finance',
        'mortgage-adviser' => 'finance', 'mortgage-broker' => 'finance',
        'pension-adviser' => 'finance', 'pensions-adviser' => 'finance',
        'insurance-brokers' => 'insurance', 'insurance' => 'insurance',
        'life-insurance-brokers' => 'insurance', 'insurance-broker' => 'insurance',
        'life-insurance-broker' => 'insurance',
        'architects' => 'property-prof', 'surveyors' => 'property-prof',
        'architect' => 'property-prof', 'architecture-firm' => 'property-prof',
        'building-surveyor' => 'property-prof', 'chartered-surveyor' => 'property-prof',
        'estate-agent' => 'property-prof',
        'hr-consultants' => 'consulting', 'consultant' => 'consulting',
        'consultancy' => 'consulting', 'business-consultant' => 'consulting',
    ];
    if (isset($map[$slug])) {
        return $map[$slug];
    }
    foreach ($map as $key => $group) {
        if (str_contains($slug, $key)) {
            return $group;
        }
    }
    if (str_contains($slug, 'solicitor') || str_contains($slug, 'lawyer') || str_contains($slug, 'conveyanc') || str_contains($slug, 'barrister') || str_contains($slug, 'legal') || str_contains($slug, 'chambers')) {
        return 'legal';
    }
    if (str_contains($slug, 'dental') || str_contains($slug, 'dentist') || str_contains($slug, 'physio') || str_contains($slug, 'gp') || str_contains($slug, 'healthcare') || str_contains($slug, 'clinic') || str_contains($slug, 'osteo') || str_contains($slug, 'chiro')) {
        return 'healthcare';
    }
    if (str_contains($slug, 'account') || str_contains($slug, 'bookkeep') || str_contains($slug, 'tax')) {
        return 'accountancy';
    }
    if (str_contains($slug, 'mortgage') || str_contains($slug, 'ifa') || str_contains($slug, 'financial') || str_contains($slug, 'wealth') || str_contains($slug, 'pension')) {
        return 'finance';
    }
    if (str_contains($slug, 'insurance') || str_contains($slug, 'broker')) {
        return 'insurance';
    }
    if (str_contains($slug, 'architect') || str_contains($slug, 'surveyor') || str_contains($slug, 'estate-agent')) {
        return 'property-prof';
    }
    return 'general';
}

function ps_group_label(string $group): string
{
    return match ($group) {
        'legal' => 'solicitors, barristers and legal practices',
        'healthcare' => 'private healthcare practices and clinics',
        'accountancy' => 'accountants, bookkeepers and tax practices',
        'finance' => 'mortgage, advice and planning firms',
        'insurance' => 'insurance and protection brokers',
        'property-prof' => 'architects, surveyors and related professionals',
        'consulting' => 'consultancies and advisory firms',
        default => 'UK professional practices',
    };
}

function ps_profession_cta_noun(string $group): string
{
    return match ($group) {
        'legal' => 'a solicitor or barrister',
        'healthcare' => 'a private GP, dentist or clinician',
        'accountancy' => 'an accountant or tax adviser',
        'finance' => 'a mortgage or financial adviser',
        'insurance' => 'an insurance broker',
        'property-prof' => 'an architect or surveyor',
        'consulting' => 'a consultant',
        default => 'the right professional',
    };
}

function ps_is_agency_keyword_slug(string $slug): bool
{
    $slug = strtolower($slug);
    foreach (['website', 'seo', 'digital-marketing', 'web-design'] as $bad) {
        if (str_contains($slug, $bad)) {
            return true;
        }
    }
    if (str_ends_with($slug, '-agency') || str_ends_with($slug, '-company')) {
        return true;
    }
    if (str_contains($slug, '-agency-') || str_contains($slug, '-company-')) {
        return true;
    }
    return false;
}

/**
 * @return list<string>
 */
function ps_demand_keyword_slugs(): array
{
    $file = PS_ROOT . '/data/keywords/PS-KEYWORDS-DEMAND-PREVIEW.txt';
    if (is_file($file)) {
        return ps_read_lines($file);
    }
    $all = ps_read_lines(PS_ROOT . '/data/keywords/PS-KEYWORDS-P0.txt');
    return array_values(array_filter($all, static fn (string $s): bool => !ps_is_agency_keyword_slug($s)));
}

function ps_profession_label_from_slug(string $slug): string
{
    $slug = preg_replace('/-near-me(-uk)?$/', '', $slug) ?? $slug;
    return ps_title_case_slug($slug);
}

function ps_scrub_scaffold_html(string $html): string
{
    $dropHeads = [
        'Preview notice',
        'Culture notes for page authors',
        'How we think about quality on this site',
        'What good looks like on our pages',
        'Next steps',
        'Website implementation notes',
        'Preview FAQs',
    ];
    foreach ($dropHeads as $h) {
        $html = preg_replace(
            '/<h2[^>]*>\s*' . preg_quote($h, '/') . '\s*<\/h2>.*?(?=<h2\b|$)/is',
            '',
            $html,
            1
        ) ?? $html;
    }
    $paraKill = [
        '/<p>[^<]*(?:PREVIEW DRAFT|preview draft scaffold|preview scaffold|not a production publish)[^<]*<\/p>/i',
        '/<p>[^<]*Until Jack (?:says|explicitly)[^<]*<\/p>/i',
        '/<p>[^<]*Preview discipline matters\.[^<]*<\/p>/i',
        '/<p>[^<]*This expansion block \(\d+\)[^<]*<\/p>/i',
        '/<p>[^<]*CloudAgent[^<]*<\/p>/i',
        '/<p>[^<]*publish_repository[^<]*<\/p>/i',
        '/<p>[^<]*Authors should also resist[^<]*<\/p>/i',
        '/<p>[^<]*Website implementation notes[^<]*<\/p>/i',
        '/<p>[^<]*treat this scaffold[^<]*<\/p>/i',
        '/<p>[^<]*FULL UK[^<]*allowlist[^<]*<\/p>/i',
        '/<p>[^<]*TOP5000[^<]*<\/p>/i',
        '/<p>[^<]*structure_index[^<]*<\/p>/i',
        '/<p>[^<]*shared_thin_shell[^<]*<\/p>/i',
        '/<p>[^<]*Unique template structure for this (?:slug|keyword)[^<]*<\/p>/i',
    ];
    foreach ($paraKill as $re) {
        $html = preg_replace($re, '', $html) ?? $html;
    }
    $html = preg_replace('/\s*\((?:solicitor|barrister|dentist|accountant|author|hub|kw)\s*·[^)]+\)/i', '', $html) ?? $html;
    // Keep “not a marketing agency for firms” intact — we ARE the middleman/referral match.
    // Do not rewrite that phrase to “client-introduction partner” (negates the sentence).
    $html = preg_replace('/(?:\s*<p>\s*<\/p>)+/', '', $html) ?? $html;
    return trim($html);
}

function ps_mid_cta_html(string $group = 'general'): string
{
    return '<aside class="mid-cta" aria-label="Ask for an introduction">'
        . '<p>Need ' . ps_h(ps_profession_cta_noun($group)) . '? Tell us what you need and we will suggest a UK firm that fits. Asking is free.</p>'
        . '<a class="cta cta-primary" href="/contact/">Ask us</a>'
        . '</aside>';
}

function ps_hero_cta_html(string $group = 'general', string $noun = ''): string
{
    $need = $noun !== '' ? $noun : ps_profession_cta_noun($group);
    return '<aside class="hero-cta" aria-label="How we help">'
        . '<p class="hero-lead">Looking for ' . ps_h($need) . '? Tell us what you need and where you are. We suggest a UK firm that fits, they quote you directly, and you decide. Asking us is free.</p>'
        . '<div class="hero-actions">'
        . '<a class="cta cta-primary" href="/contact/">Tell us what you need</a>'
        . '<a class="cta cta-secondary" href="' . ps_h(ps_tel_url()) . '">Call ' . ps_h((string) ps_config()['phone_display']) . '</a>'
        . '</div></aside>';
}

function ps_figure_row_html(string $label, string $group = 'general'): string
{
    $pick = ['healthcare' => ['healthcare-consult', 'A stethoscope on a desk in a consulting room'], 'insurance' => ['insurance-advisory', 'Folders, house keys and a model house on a table'], 'finance' => ['finance-desk', 'A ledger, folders and a laptop showing charts'], 'property-prof' => ['insurance-advisory', 'Folders, house keys and a model house on a table'], 'accountancy' => ['finance-desk', 'A ledger, folders and a laptop showing charts']];
    [$img, $alt] = $pick[$group] ?? ['hero-workshop', 'A meeting table with papers and a tablet'];
    return '<p class="page-pic"><img src="/assets/images/' . $img . '-1280.webp" srcset="/assets/images/' . $img . '-640.webp 640w, /assets/images/' . $img . '-1280.webp 1280w" sizes="(max-width:900px) 92vw, 1100px" alt="' . ps_h($alt) . '" width="1280" height="720" loading="lazy" decoding="async"></p>';
}

function ps_human_faqs(string $label, string $group, string $noun = ''): array
{
    return [
        ['Does it cost anything to ask?', 'No. Sending us an enquiry is free and you are not tied to anything. If you go ahead with a firm, you pay that firm the fee you agreed with them.'],
        ['How soon will I hear back?', 'We aim to reply within a few working days. Tell us if it is urgent and ring us as well. How fast the firm can see you depends on how busy they are.'],
        ['Do you give advice yourselves?', 'No. We make introductions. Legal, medical, tax and financial advice comes from the firm you choose.'],
        ['Do I have to accept the quote?', 'No. Ask questions, compare it with others, or say no. If the firm is not right for you, tell us and we will look again.'],
        ['What if nobody near me fits?', 'We will say so. Many firms work by phone or video, so we will ask whether that would suit you.'],
    ];
}

function ps_service_delivery_html(string $label, string $group = 'general'): string
{
    $steps = [
        ['Tell us what you need', 'A couple of lines, your town or postcode, and how soon. Leave out private papers for now.'],
        ['We suggest a firm', 'We look for one that does that type of work and can take it on.'],
        ['They quote you', 'The firm contacts you, asks what it needs to know and gives you its price.'],
        ['You decide', 'Check them on their register, ask questions, then say yes or no.'],
    ];
    $html = '<section class="service-panel" aria-labelledby="how-it-works"><h2 id="how-it-works">How it works</h2><div class="service-grid">';
    foreach ($steps as $i => [$t, $d]) {
        $html .= '<div class="service-card"><h3>' . ($i + 1) . '. ' . ps_h($t) . '</h3><p>' . ps_h($d) . '</p></div>';
    }
    return $html . '</div><p class="service-note">Run a firm and want introductions? <a href="/contact/">Tell us</a> what you do, where, and how many you can take on.</p></section>';
}

function ps_faq_accordionize(string $html): string
{
    if (!preg_match('/<h2([^>]*)>([^<]*FAQ[^<]*)<\/h2>/i', $html, $hm, PREG_OFFSET_CAPTURE)) {
        return $html;
    }
    $h2Start = (int) $hm[0][1];
    $h2Len = strlen($hm[0][0]);
    $after = substr($html, $h2Start + $h2Len);
    $nextH2 = preg_match('/<h2\b/i', $after, $nm, PREG_OFFSET_CAPTURE)
        ? (int) $nm[0][1]
        : strlen($after);
    $faqChunk = substr($after, 0, $nextH2);
    $remainder = substr($after, $nextH2);

    $items = [];
    if (preg_match_all('/<h3>(.*?)<\/h3>\s*<p>(.*?)<\/p>/is', $faqChunk, $m, PREG_SET_ORDER)) {
        foreach ($m as $row) {
            $items[] = [trim(strip_tags($row[1])), $row[2]];
        }
    }
    if ($items === [] && preg_match_all('/<p>\s*<strong>(.*?)<\/strong>\s*<\/p>\s*<p>(.*?)<\/p>/is', $faqChunk, $m2, PREG_SET_ORDER)) {
        foreach ($m2 as $row) {
            $items[] = [trim(strip_tags($row[1])), $row[2]];
        }
    }
    if ($items === []) {
        return $html;
    }

    // Drop debug / ops FAQs
    $clean = [];
    foreach ($items as [$q, $a]) {
        if (preg_match('/live production|thin template|keyword pages work|FULL UK|allowlist|preview draft|Jack explicitly|shared.?thin|structure index|TEMPLATE-KEYWORD/i', $q . ' ' . strip_tags($a))) {
            continue;
        }
        $clean[] = [$q, $a];
    }
    if ($clean === []) {
        return substr($html, 0, $h2Start) . $remainder;
    }

    $attrs = $hm[1][0];
    if (!str_contains($attrs, 'id=')) {
        $attrs .= ' id="faqs"';
    }
    $acc = '<h2' . $attrs . '>' . $hm[2][0] . '</h2>' . "\n"
        . '<div class="faq-accordion" data-accordion="faqs">' . "\n";
    foreach ($clean as [$q, $a]) {
        $acc .= '<details class="faq-item"><summary>' . ps_h($q) . '</summary>'
            . '<div class="faq-answer"><p>' . $a . '</p></div></details>' . "\n";
    }
    $acc .= '</div>' . "\n";
    return substr($html, 0, $h2Start) . $acc . $remainder;
}

function ps_faq_markup(array $faqs): string
{
    $html = '<h2 id="faqs">FAQs</h2><div class="faq-accordion" data-accordion="faqs">';
    foreach ($faqs as [$q, $a]) {
        $html .= '<details class="faq-item"><summary>' . ps_h($q) . '</summary>'
            . '<div class="faq-answer"><p>' . ps_h($a) . '</p></div></details>';
    }
    return $html . '</div>';
}

/**
 * Full client-facing hub/keyword article body (≥800 words target via rich sections).
 *
 * @return array{html:string,h2:list<string>}
 */
/** One line for each profession in data/hubs/hubs.txt: slug|heading|noun|lead|what they do|what to ask|how they charge|register|good to know */
function ps_hubs(): array
{
    static $hubs = null;
    if ($hubs === null) {
        $hubs = [];
        foreach (ps_read_lines(PS_ROOT . '/data/hubs/hubs.txt') as $line) {
            $f = explode('|', $line);
            if (count($f) !== 9) {
                throw new RuntimeException('hubs.txt line needs 9 parts: ' . $f[0]);
            }
            $hubs[$f[0]] = array_combine(['slug', 'h1', 'noun', 'lead', 'does', 'ask', 'fees', 'reg', 'know'], $f);
        }
    }
    return $hubs;
}

/** Where to check each kind of professional. */
function ps_register_text(string $key): string
{
    $a = static fn (string $u, string $t): string => '<a href="' . $u . '" rel="noopener">' . $t . '</a>';
    return match ($key) {
        'sra' => 'In England and Wales, look them up on the ' . $a('https://www.sra.org.uk/solicitors-register', 'Solicitors Register') . '. In Scotland and Northern Ireland, check with that country&rsquo;s Law Society.',
        'bar' => 'Look for them on the Barristers&rsquo; Register kept by the Bar Standards Board. It shows whether they can take work straight from the public.',
        'clc' => 'They should be regulated by the Council for Licensed Conveyancers or the Solicitors Regulation Authority. You can search the ' . $a('https://www.sra.org.uk/solicitors-register', 'Solicitors Register') . ' online.',
        'notary' => 'Notaries in England and Wales are regulated by the Faculty Office, which lists everyone allowed to practise.',
        'mediator' => 'For family cases, look for a mediator accredited by the Family Mediation Council. For other disputes, ask about their training and professional body.',
        'iaa' => 'Use the official ' . $a('https://www.gov.uk/find-an-immigration-adviser', 'GOV.UK adviser search') . '. Solicitors can also advise and are on the ' . $a('https://www.sra.org.uk/solicitors-register', 'Solicitors Register') . '.',
        'wills' => 'If they are a solicitor, check the ' . $a('https://www.sra.org.uk/solicitors-register', 'Solicitors Register') . '. If not, ask which professional body they belong to and what happens if something goes wrong.',
        'ipreg' => 'Patent attorneys in the UK are regulated by IPReg, which has a public register.',
        'acc' => 'Anyone can call themselves an accountant. Ask which body they belong to, such as ICAEW, ACCA or CIMA, then check their name on that body&rsquo;s website.',
        'book' => 'There is no licence for this work, so ask about training, insurance and membership of a body such as the ICB, AAT or CIPP, and who supervises them for money laundering checks.',
        'tax' => 'Look for a Chartered Tax Adviser, and check the name with the Chartered Institute of Taxation or the Association of Taxation Technicians.',
        'audit' => 'Statutory auditors must be on the Register of Statutory Auditors. Ask for their registration number.',
        'ip' => 'They must be licensed. The Insolvency Service keeps a list of insolvency practitioners on GOV.UK.',
        'fca' => 'Check the firm and the person on the ' . $a('https://register.fca.org.uk/s/', 'Financial Services Register') . ', and ring them on the number shown there.',
        'gmc' => 'Check the doctor on the ' . $a('https://www.gmc-uk.org/registers', 'GMC registers') . '. In England, clinics should also be registered with the Care Quality Commission. Wales, Scotland and Northern Ireland have their own inspectors.',
        'hfea' => 'Clinics offering IVF and similar treatment must be licensed by the HFEA. Doctors are on the ' . $a('https://www.gmc-uk.org/registers', 'GMC registers') . '.',
        'gdc' => 'Every dentist, hygienist and dental nurse must be on the ' . $a('https://olr.gdc-uk.org/', 'General Dental Council registers') . '.',
        'hcpc' => 'They must be registered. Search by name on the ' . $a('https://www.hcpc-uk.org/check-the-register/', 'HCPC Register') . '.',
        'gcc' => 'They must be registered with the General Chiropractic Council. You can find its register through the ' . $a('https://professionalstandards.org.uk/check-practitioners/practitioner', 'Professional Standards Authority') . '.',
        'gosc' => 'They must be registered with the General Osteopathic Council. You can find its register through the ' . $a('https://professionalstandards.org.uk/check-practitioners/practitioner', 'Professional Standards Authority') . '.',
        'hear' => 'Hearing aid dispensers must be on the ' . $a('https://www.hcpc-uk.org/check-the-register/', 'HCPC Register') . '.',
        'goc' => 'Optometrists and dispensing opticians must be registered with the General Optical Council. You can find its register through the ' . $a('https://professionalstandards.org.uk/check-practitioners/practitioner', 'Professional Standards Authority') . '.',
        'bacp' => 'Counsellor and therapist are not protected titles. Look for someone on a register approved by the ' . $a('https://professionalstandards.org.uk/check-practitioners/practitioner', 'Professional Standards Authority') . ', such as BACP or UKCP. Practitioner psychologists are on the HCPC Register.',
        'cqc' => 'Ask about training, insurance and who pays them. Care homes and home care firms in England are registered with the Care Quality Commission, which publishes inspection ratings.',
        'rcvs' => 'Look up the vet or practice on ' . $a('https://findavet.rcvs.org.uk/', 'Find a Vet') . ', run by the Royal College of Veterinary Surgeons.',
        'arb' => 'The title is protected. Check the Architects Register, which you can reach from the ' . $a('https://www.planningportal.co.uk/planning/planning-applications/find-a-trade-professional/', 'Planning Portal') . '.',
        'rics' => 'Look for a chartered surveyor and check the name with ' . $a('https://www.rics.org/find-a-member', 'RICS') . '.',
        'rtpi' => 'Look for a chartered town planner who belongs to the Royal Town Planning Institute. The ' . $a('https://www.planningportal.co.uk/planning/planning-applications/find-a-trade-professional/', 'Planning Portal') . ' links to its directory.',
        'trans' => 'Look for a member of the Institute of Translation and Interpreting or the Chartered Institute of Linguists.',
        'ifoa' => 'Look for a Fellow of the Institute and Faculty of Actuaries. It has a public directory.',
        'fun' => 'Funeral directors are not licensed. Look for a member of NAFD or SAIF, which have codes of practice. Prepaid plan providers must be on the ' . $a('https://register.fca.org.uk/s/', 'Financial Services Register') . '.',
        default => 'There is no licence for this work. Ask for two recent clients you can ring, proof of insurance and membership of a professional body, then check each one.',
    };
}

/** Searches that belong to a profession, so the profession page can link to them. */
function ps_hub_searches(string $slug): array
{
    static $map = null;
    if ($map === null) {
        $map = [];
        foreach (glob(PS_ROOT . '/pages/keywords/*.md') ?: [] as $file) {
            $f = ps_parse_front_matter((string) file_get_contents($file));
            $map[basename(rtrim((string) ($f['hub'] ?? ''), '/'))][basename($file, '.md')] = (string) preg_replace('/\s*\|.*$/', '', (string) ($f['title'] ?? ''));
        }
    }
    return $map[$slug] ?? [];
}

/** @return array{html:string,h2:list<string>} */
function ps_client_facing_article(string $slug, string $kind = 'hub'): array
{
    $h = ps_hubs()[$slug] ?? throw new RuntimeException('no words for ' . $slug);
    $group = ps_vertical_group($slug);
    $list = static fn (string $v): string => '<ul>' . implode('', array_map(static fn (string $x): string => '<li>' . ps_h(trim($x)) . '</li>', explode(';', $v))) . '</ul>';
    $html = ps_hero_cta_html($group, $h['noun'])
        . '<p>' . ps_h($h['lead']) . '</p>'
        . '<h2>What they can help with</h2>' . $list($h['does'])
        . ps_figure_row_html($h['h1'], $group)
        . '<h2>What to ask before you choose</h2>' . $list($h['ask'])
        . '<h2>How they charge</h2><p>' . ps_h($h['fees']) . '</p>'
        . '<h2>How to check them</h2><p>' . ps_register_text($h['reg']) . '</p>'
        . '<h2>Good to know</h2><p>' . ps_h($h['know']) . '</p>'
        . ps_service_delivery_html($h['h1'], $group);
    $links = ps_hub_searches($slug);
    if ($links !== []) {
        asort($links);
        $html .= '<h2>Help with something specific</h2><ul class="hub-index-list">';
        foreach ($links as $k => $t) {
            $html .= '<li><a href="/keywords/' . ps_h($k) . '/">' . ps_h($t) . '</a></li>';
        }
        $html .= '</ul>';
    }
    $html .= ps_faq_markup(ps_human_faqs($h['h1'], $group));
    return ['html' => $html, 'h2' => ['What they can help with', 'What to ask before you choose', 'How they charge', 'How to check them', 'Good to know']];
}

function ps_path_vertical(string $path): array
{
    $path = trim($path, '/');
    if (str_starts_with($path, 'hubs/')) {
        $slug = basename($path);
        return [ps_title_case_slug($slug), ps_vertical_group($slug)];
    }
    if (str_starts_with($path, 'keywords/')) {
        $parts = explode('/', $path);
        $slug = $parts[1] ?? '';
        return [ps_profession_label_from_slug($slug), ps_vertical_group($slug)];
    }
    return ['Professional Services', 'general'];
}

/**
 * Agency-intent filter for end-client keyword pages (INTENT-LOCK-MIDDLEMAN).
 * Profession names such as "recruitment agency" are end-client demand and stay IN.
 */
function ps_is_agency_keyword_slug_strict(string $slug): bool
{
    $slug = strtolower($slug);
    foreach (['website', 'web-design', 'digital-marketing', 'marketing-agency', 'seo-agency', 'local-seo'] as $bad) {
        if (str_contains($slug, $bad)) {
            return true;
        }
    }
    return in_array('seo', explode('-', $slug), true);
}
