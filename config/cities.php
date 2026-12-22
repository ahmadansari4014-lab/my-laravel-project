<?php

/*
|--------------------------------------------------------------------------
| City pages (/real-estate-virtual-assistant/{slug})
|--------------------------------------------------------------------------
|
| We work remotely: never imply a local office or name local clients here.
| Each city needs its own checked local facts, or search engines treat the
| pages as copies. Recheck 'dates' when the state's contract form changes
| (last checked December 2026, sources in 'source').
|
*/

return [

    'dallas' => [
        'city' => 'Dallas',
        'area' => 'Dallas and North Texas',
        'zone' => 'Central Time',
        'mls' => 'NTREIS',
        // Calls to find buyers or sellers need a license in Texas, Arizona and North Carolina (see config/states.php)
        'hide_services' => ['cold-calling'],
        'photo' => 'Images/bg/cities/dallas.webp',
        'intro' => 'Remote support for agents in Dallas and North Texas, built around NTREIS listings, Texas contract dates and your Central Time day.',
        'dates_title' => 'Texas contract dates your assistant tracks',
        'dates_text' => 'On the standard Texas resale contract, the first few days matter most. This is how your assistant helps you stay ahead of them.',
        'dates' => [
            ['Within 3 days', 'Option fee and earnest money', 'Both are due to the escrow agent within 3 days of the effective date.', 'Checks with the escrow agent that both arrived, then files the receipt.'],
            ['By 5:00 PM', 'End of the option period', 'Notice to terminate must be given by 5:00 PM local time on the last day.', 'Puts the date on your calendar and reminds you the day before and that morning.'],
            ['Weekends', 'When the deposit deadline moves', 'If the last day to deliver the money is a weekend or legal holiday, it moves to the next business day.', 'Works out the real date and confirms it with you and the title company.'],
        ],
        'source' => ['Texas Real Estate Commission, One to Four Family Residential Contract (Resale), form 20-19', 'https://www.trec.texas.gov/sites/default/files/pdf-forms/20-19_3.pdf'],
        'local_title' => 'Made for a spread-out market',
        'local' => 'A morning in Frisco and an afternoon in Fort Worth leaves a lot of time in the car. Your assistant groups showings by area, confirms them while you drive, and answers new leads before you park.',
        'faq' => ['Can your assistant work in NTREIS?', 'Your assistant prepares and updates listings for your approval. NTREIS and your broker decide what access an assistant can have, so we follow their rules on logins and set that up with you first.'],
    ],

    'phoenix' => [
        'city' => 'Phoenix',
        'area' => 'Phoenix and the Valley',
        'zone' => 'Arizona time',
        'mls' => 'ARMLS',
        'hide_services' => ['cold-calling'],
        'photo' => 'Images/bg/cities/phoenix.webp',
        'intro' => 'Remote support for agents in Phoenix, Scottsdale, Mesa and across the Valley, on Arizona time all year round.',
        'dates_title' => 'Arizona inspection dates your assistant tracks',
        'dates_text' => 'In Arizona, the inspection period and the BINSR set the pace of the deal. Missing a reply can decide the outcome for your client.',
        'dates' => [
            ['10 days', 'Inspection period', 'The standard contract gives the buyer 10 days from acceptance, unless you agree something else.', 'Books the inspectors early and collects every report in one folder.'],
            ['5 days', 'Seller\'s response to the BINSR', 'Once the buyer sends the inspection notice, the seller has 5 days to respond.', 'Tracks delivery, starts the count and chases the reply.'],
            ['5 days', 'Buyer\'s decision', 'If the seller will not fix everything, the buyer has 5 days to cancel or go ahead. No reply means going ahead.', 'Reminds you early, so your client never decides by accident.'],
        ],
        'source' => ['Arizona Association of Realtors, Residential Resale Purchase Contract, section 6 (sample form)', 'https://www.aaronline.com/wp-content/uploads/2016/09/AAR_RPC_Feb16_Sample.pdf'],
        'local_title' => 'One time zone, all year',
        'local' => 'Most of Arizona does not change its clocks, so the gap with out-of-state buyers, lenders and relatives shifts twice a year. Your assistant works on Phoenix time and puts both time zones on every call invite.',
        'faq' => ['Can your assistant work in ARMLS?', 'Your assistant prepares and updates listings for your approval. ARMLS and your broker decide what access an assistant can have, so we follow their rules on logins and set that up with you first.'],
    ],

    'tampa' => [
        'city' => 'Tampa',
        'area' => 'Tampa Bay',
        'zone' => 'Eastern Time',
        'mls' => 'Stellar MLS',
        'photo' => 'Images/bg/cities/tampa.webp',
        'intro' => 'Remote support for agents in Tampa, St. Petersburg and Clearwater, with extra help for the paperwork that comes with Florida condos.',
        'dates_title' => 'Florida contract dates your assistant tracks',
        'dates_text' => 'The Florida "AS IS" contract fills in its own deadlines when a line is left blank. Your assistant checks which ones apply to your file.',
        'dates' => [
            ['3 days', 'First deposit', 'Due within 3 days of the effective date if the contract leaves the line blank.', 'Confirms the deposit with the escrow agent and files the receipt.'],
            ['15 days', 'Inspection period', 'The buyer has 15 days if no other number is written in.', 'Schedules the inspections and reminds you before the period ends.'],
            ['7 business days', 'Condo documents', 'On a condo resale, the buyer can cancel within 7 days of signing and receiving the documents, not counting weekends and holidays.', 'Requests the documents early and records the date they were received.'],
        ],
        'source' => ['Florida Realtors and Florida Bar "AS IS" contract, and Florida Statutes section 718.503', 'https://www.flsenate.gov/Laws/Statutes/2026/718.503'],
        'local_title' => 'Condo files take more chasing',
        'local' => 'Association documents, budgets, approval forms and insurance quotes all come from different people. Your assistant keeps one list of what has been requested, what has arrived and who to call next.',
        'faq' => ['Can your assistant work in Stellar MLS?', 'Your assistant prepares and updates listings for your approval. Stellar MLS and your broker decide what access an assistant can have, so we follow their rules on logins and set that up with you first.'],
    ],

    'charlotte' => [
        'city' => 'Charlotte',
        'area' => 'Charlotte and nearby towns',
        'zone' => 'Eastern Time',
        'mls' => 'Canopy MLS',
        'hide_services' => ['cold-calling'],
        'photo' => 'Images/bg/cities/charlotte.webp',
        'intro' => 'Remote support for agents in Charlotte and nearby towns, organized around North Carolina\'s due diligence period.',
        'dates_title' => 'North Carolina due diligence, kept on track',
        'dates_text' => 'Buyers in North Carolina pay for the right to walk away, and that right ends at a set hour. Your assistant works backward from it.',
        'dates' => [
            ['At the start', 'Due diligence fee', 'The buyer pays an agreed fee to the seller, and usually does not get it back if they walk away.', 'Confirms the fee was delivered and keeps proof in the file.'],
            ['During the period', 'Inspections, appraisal and loan', 'Everything the buyer needs to decide should be back before the period ends.', 'Books each one on day one and tells you which reports are late.'],
            ['Before 5:00 PM', 'Last day to end the contract', 'Written notice has to reach the seller\'s side before 5:00 PM on the last day.', 'Reminds you two days before, the day before and that morning.'],
        ],
        'source' => ['NC Realtors, guidance on the due diligence period', 'https://ncrealtors.org/risk-tool/due-diligence-period-broker'],
        'local_title' => 'Two states, two sets of forms',
        'local' => 'Many Charlotte agents also work across the line in Fort Mill and Rock Hill, where South Carolina forms apply. If you are licensed in both, your assistant keeps a separate checklist for each state.',
        'faq' => ['Can your assistant work in Canopy MLS?', 'Your assistant prepares and updates listings for your approval. Canopy MLS and your broker decide what access an assistant can have, so we follow their rules on logins and set that up with you first.'],
    ],

];
