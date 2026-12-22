<?php

/*
|--------------------------------------------------------------------------
| State pages (/real-estate-virtual-assistant/{slug})
|--------------------------------------------------------------------------
|
| Shown with the same view as config/cities.php and under the same rules: we
| work remotely, so never imply a local office, and every fact needs a checked
| source. 'rules' covers what an unlicensed assistant may do in that state.
| Last checked December 2026.
|
*/

return [

    'florida' => [
        'city' => 'Florida',
        'title' => 'Florida Real Estate Virtual Assistant for Agents',
        'zone' => 'your local time (Eastern or Central)',
        'mls' => 'Stellar MLS, MIAMI REALTORS MLS, realMLS or your own',
        'photo' => 'Images/bg/cities/florida.webp',
        'intro' => 'Remote support for Florida agents and teams: listings, CRM, marketing and contract dates, from Miami to Jacksonville and the Gulf Coast.',
        'dates_title' => 'Florida contract dates your assistant tracks',
        'dates_text' => 'The Florida "AS IS" contract was updated in December 2026 to make its deadlines clearer. These are the dates that often get missed after the first week.',
        'dates' => [
            ['30 days', 'Loan approval', 'The buyer has 30 days from the effective date to get loan approval if the contract leaves the line blank.', 'Checks in with the lender each week and warns you before the period runs out.'],
            ['15 days before closing', 'Title evidence', 'On a financed deal, title evidence is due at least 15 days before closing if no other number is written in.', 'Asks the title company for a delivery date early and files the documents.'],
            ['Weekends', 'When a deadline moves', 'A counted deadline that lands on a weekend or holiday moves to the next business day. Dates for offers and counteroffers do not.', 'Works out the real date for each deadline and confirms it with you.'],
        ],
        'source' => ['Florida Realtors and Florida Bar "AS IS" contract, version 8, December 2026', 'https://www.floridarealtors.org/news-media/news-articles/2026/12/florida-realtors-updates-contracts-and-forms'],
        'rules' => [
            'text' => 'Florida has published a list of tasks an unlicensed assistant may do. It covers most of the daily admin that keeps you at your desk.',
            'can' => ['Answer the phone and forward calls', 'Fill out MLS listings', 'Schedule showings for you', 'Follow up on loan status and order inspections you approve', 'Prepare ads and flyers for your approval'],
            'licensed' => ['Showing property and giving advice on price or terms', 'Approving contract forms, which an assistant may only type', 'Prospecting calls are not on the list, so we check with your broker first'],
            'source' => ['Florida DBPR list of permitted activities, in the Jacksonville Daily Record', 'https://www.jaxdailyrecord.com/news/2013/jul/12/guidelines-unlicensed-assistants'],
        ],
        'local_title' => 'Buyers who are not in town',
        'local' => 'Many Florida buyers shop from another state or another country. Your assistant sets up video tours, puts both time zones on every invite and keeps the paperwork moving while your client is away.',
        'faq' => ['Do you have a Florida office?', 'No. Your assistant works remotely, during your Florida business hours. You get one dedicated person who learns your CRM, your MLS rules and the way you like things done.'],
    ],

    'california' => [
        'city' => 'California',
        'title' => 'California Real Estate Virtual Assistant for Agents',
        'zone' => 'Pacific Time',
        'mls' => 'CRMLS, MLSListings, SDMLS, MetroList or your own',
        'photo' => 'Images/bg/cities/california.webp',
        'intro' => 'Remote support for California agents and teams, with extra care for the disclosures and contingency dates that fill every California file.',
        'dates_title' => 'California contract dates your assistant tracks',
        'dates_text' => 'The California purchase agreement sets a standard timeline from the day of acceptance. You and your client can change it, so your assistant works from the signed version.',
        'dates' => [
            ['3 business days', 'Initial deposit', 'The buyer\'s deposit is due to escrow within 3 business days after acceptance.', 'Confirms with escrow that it arrived and files the receipt.'],
            ['7 days', 'Seller disclosures', 'The seller has 7 days after acceptance to deliver the disclosure documents.', 'Keeps a checklist of every form, and chases the ones still missing.'],
            ['17 days', 'Contingencies', 'Inspection, loan, appraisal and insurance contingencies are each set at 17 days after acceptance.', 'Tracks each one on its own line and reminds you before the date.'],
        ],
        'source' => ['ListedKit summary of the C.A.R. Residential Purchase Agreement, revised 6/26', 'https://www.listedkit.com/state/ca'],
        'rules' => [
            'text' => 'California lets an unlicensed assistant do a lot, as long as a licensee supervises and approves the work.',
            'can' => ['Prepare documents for your review', 'Order inspections, reports and other services you approve', 'Book appointments', 'Deliver documents and collect signatures', 'Make first-contact calls that only check for general interest'],
            'licensed' => ['Persuading someone to use your broker\'s services', 'Showing a property or discussing sale terms', 'Explaining what a document means to a client'],
            'source' => ['California Department of Real Estate, Guidelines for Unlicensed Assistants', 'https://www.dre.ca.gov/files/pdf/faqs/guide_unlic_asst.pdf'],
        ],
        'local_title' => 'A lot of paper per sale',
        'local' => 'Transfer disclosures, hazard reports, questionnaires and insurance quotes all need to be sent, signed and stored. Your assistant keeps one folder per file, with a clear list of what is signed and what is not.',
        'faq' => ['Can your assistant act as my transaction coordinator?', 'Your assistant can handle the admin side: timelines, reminders, document collection and file completion. You or your broker review the documents and speak to clients about what they mean.'],
    ],

    'texas' => [
        'city' => 'Texas',
        'title' => 'Texas Real Estate Virtual Assistant for Agents',
        'zone' => 'your local time (Central or Mountain)',
        'mls' => 'HAR, NTREIS, Unlock MLS, SABOR or your own',
        'photo' => 'Images/bg/cities/texas.webp',
        'intro' => 'Remote support for Texas agents and teams in Houston, Austin, San Antonio, Dallas and beyond, set up around the state\'s own contract and assistant rules.',
        'dates_title' => 'Texas contract dates your assistant tracks',
        'dates_text' => 'Texas agents work from state forms, and the resale contract was replaced in May 2026. After the option period, these are the dates to watch.',
        'dates' => [
            ['Every new file', 'The current form', 'Form 20-19, dated May 4, 2026, replaced form 20-18.', 'Checks the form number on every new file and tells you if an old one was used.'],
            ['20 days', 'Title commitment', 'The seller must provide the title commitment within 20 days after the title company receives the contract.', 'Records the day the title company got the contract and follows up before day 20.'],
            ['3 days before closing', 'New survey', 'When a new survey is needed, it is due no later than 3 days before closing.', 'Books the surveyor early and confirms delivery with the title company.'],
        ],
        'source' => ['Texas Real Estate Commission, One to Four Family Residential Contract (Resale), form 20-19', 'https://www.trec.texas.gov/sites/default/files/pdf-forms/20-19_3.pdf'],
        'rules' => [
            'text' => 'Texas is strict about who may call and show. We plan the work around those limits from day one.',
            'can' => ['Arrange showing appointments for you', 'Confirm details you already advertised', 'Handle office admin, orders and scheduling', 'Type contract details exactly as you direct'],
            'licensed' => ['Calls to find out if someone wants to buy, sell or lease', 'Opening a property for a buyer or hosting an open house', 'Reviewing a contract'],
            'source' => ['Texas Real Estate Commission, guidance on unlicensed assistants', 'https://trec.texas.gov/article/can-you-use-unlicensed-individuals-help-your-texas-real-estate-transactions-it-depends'],
        ],
        'hide_services' => ['cold-calling'],
        'local_title' => 'Several big markets, one system',
        'local' => 'Houston, Austin, San Antonio and Dallas each have their own MLS and their own habits. If your team works in more than one, your assistant keeps a checklist for each and a single calendar for everything.',
        'faq' => ['Can your assistant make cold calls for me in Texas?', 'Not to find new buyers or sellers. Texas says those calls need a license holder. Your assistant can prepare your call list, log your notes, and book appointments once you have spoken with the person.'],
    ],

];
