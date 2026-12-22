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

    'arizona' => [
        'city' => 'Arizona',
        'title' => 'Arizona Real Estate Virtual Assistant for Agents',
        'zone' => 'Arizona time',
        'mls' => 'ARMLS, MLS of Southern Arizona or your own',
        'photo' => 'Images/bg/cities/arizona.webp',
        'intro' => 'Remote support for Arizona agents and teams, from Phoenix and Scottsdale to Tucson and Flagstaff, for the admin behind every sale.',
        'dates_title' => 'Arizona contract dates your assistant tracks',
        'dates_text' => 'Everyone watches the inspection period. These shorter clocks in the Arizona resale contract are easier to miss.',
        'dates' => [
            ['3 days', 'Loan application', 'A buyer who needs a loan has 3 days after contract acceptance to complete the application.', 'Checks with the lender that the application is in and notes the date.'],
            ['5 days', 'Low appraisal', 'If the home does not appraise, the buyer has 5 days after hearing the value to cancel.', 'Records when the notice arrived and reminds you before the time is up.'],
            ['3 days', 'Cure period', 'After a written notice that something was not done, the other side has 3 days to fix it before it becomes a breach.', 'Logs the delivery time of every notice and tells you the same day.'],
        ],
        'source' => ['Arizona Association of Realtors, Residential Resale Purchase Contract', 'https://www.aaronline.com/final-residential-resale-real-estate-purchase-contract-form-nov-2025-redline'],
        'rules' => [
            'text' => 'Arizona keeps the list short. An unlicensed assistant does clerical work, under the direct supervision and employment of an Arizona licensee, so agree the setup with your broker first.',
            'can' => ['Answer and forward calls, and take down caller details', 'File, copy, scan and mail', 'Handle errands such as supplies and sign checks'],
            'licensed' => ['Helping to find prospects for a sale or lease', 'Creating original documents', 'Giving advice, prices or opinions of value', 'Negotiating with anyone about a property'],
            'source' => ['Arizona Department of Real Estate, policy statement 2025.02 on unlicensed assistants', 'https://azre.gov/sites/default/files/No.%202025.02%20-%20Unlicensed%20Assistants.pdf'],
        ],
        'hide_services' => ['cold-calling'],
        'local_title' => 'Winter visitors, busy months',
        'local' => 'Many Arizona sellers and buyers live in another state for part of the year. Your assistant keeps their contact details, time zones and signing plans in one place, so nobody is chased at the wrong hour.',
        'faq' => ['Can your assistant prospect for me in Arizona?', 'No. Arizona says an unlicensed assistant cannot help find prospects. Your assistant can keep your CRM clean, prepare your call list and log the results after you call.'],
    ],

    'north-carolina' => [
        'city' => 'North Carolina',
        'title' => 'North Carolina Real Estate Virtual Assistant',
        'zone' => 'Eastern Time',
        'mls' => 'Canopy MLS, Doorify MLS, Triad MLS or your own',
        'photo' => 'Images/bg/cities/north-carolina.webp',
        'intro' => 'Remote support for North Carolina brokers in Raleigh, Charlotte, Greensboro and the coast, organized around the state\'s own offer form.',
        'dates_title' => 'North Carolina contract dates your assistant tracks',
        'dates_text' => 'Form 2-T changed in 2026, including when the due diligence fee is late. These are the money and closing dates to watch.',
        'dates' => [
            ['Next banking day', 'Due diligence fee', 'The fee must reach the seller no later than the next banking day after the effective date.', 'Confirms delivery that day and saves the proof in the file.'],
            ['5 days', 'Initial earnest money', 'Earnest money is due to the escrow agent within 5 days of the effective date.', 'Checks with the escrow agent and files the receipt.'],
            ['7 days', 'Delay in closing', 'A side that is acting in good faith can be up to 7 days late to settle. After that, the other side may end the contract.', 'Tracks what the closing attorney still needs and warns you early.'],
        ],
        'source' => ['NC Realtors, Offer to Purchase and Contract, Standard Form 2-T', 'https://www.ncrealtors.org/wp-content/uploads/markedup0726-2-T.pdf'],
        'rules' => [
            'text' => 'North Carolina allows unlicensed help with administrative work. Finding clients and talking buyers through a home or a contract is for licensed brokers.',
            'can' => ['Handle administrative tasks that need no license', 'Confirm that a property is listed, and who has the listing', 'Share simple ad details such as location and price'],
            'licensed' => ['Prospecting calls and soliciting buyers or sellers', 'Showing property to buyers', 'Discussing or explaining offers and contracts'],
            'source' => ['North Carolina Real Estate Commission bulletin on unlicensed activity, with NC Realtors guidance', 'https://bulletins.ncrec.gov/brokers-consumers-should-beware-of-unlicensed-activity-in-north-carolina/'],
        ],
        'hide_services' => ['cold-calling'],
        'local_title' => 'Closings run through an attorney',
        'local' => 'The closing attorney needs documents from the lender, both sides and sometimes an association. Your assistant keeps one list of what the attorney has asked for, who owes it and when it was sent.',
        'faq' => ['Can your assistant call leads for me in North Carolina?', 'Not to find new clients. The state says prospecting needs an active license. Your assistant can organize your leads, prepare the call list and keep your CRM up to date.'],
    ],

    'georgia' => [
        'city' => 'Georgia',
        'title' => 'Georgia Real Estate Virtual Assistant for Agents',
        'zone' => 'Eastern Time',
        'mls' => 'FMLS, Georgia MLS or your own',
        'photo' => 'Images/bg/cities/georgia.webp',
        'intro' => 'Remote support for Georgia agents and teams in Atlanta, Savannah, Augusta and beyond, planned around Georgia\'s clear rules for support staff.',
        'dates_title' => 'Georgia contract changes your assistant tracks',
        'dates_text' => 'The Georgia Realtors purchase agreement changed for 2026. Old habits on closing dates can now cost a deal.',
        'dates' => [
            ['8 days', 'Extending the closing', 'The buyer and the seller can each extend the closing once by 8 days, for the reasons listed in the contract.', 'Notes which side has used its extension and updates every calendar.'],
            ['11:59 PM', 'Notice to extend', 'Notice is now accepted until 11:59 PM on the closing date. The old 8:00 PM cut-off is gone.', 'Asks the lender and attorney for a status days ahead, so notice goes out early.'],
            ['At the start', 'Earnest money', 'A check or ACH for earnest money must come from a US financial institution.', 'Asks overseas buyers how they will pay before the contract is signed.'],
        ],
        'source' => ['Georgia Association of Realtors, 2026 forms changes', 'https://garealtor.com/wp-content/uploads/GAR-2026-Forms-Changes.pdf'],
        'rules' => [
            'text' => 'Georgia publishes two lists for support staff: what they may do and what they may never do. That makes it easy to plan the work.',
            'can' => ['Submit listing data to the MLS', 'Answer phones and forward calls and emails', 'Schedule showings, inspections and closings', 'Check loan status and assemble closing documents', 'Write ads and type contract forms for approval'],
            'licensed' => ['Cold calls or any contact with the public to find prospects', 'Showing property or hosting an open house', 'Explaining a contract or listing to anyone outside the firm', 'Negotiating commissions or fees'],
            'source' => ['Georgia Real Estate Commission, Rule 520-1-.07', 'https://regulations.justia.com/states/georgia/department-520/chapter-520-1/rule-520-1-07'],
        ],
        'hide_services' => ['cold-calling'],
        'local_title' => 'Two MLS systems, one listing',
        'local' => 'Many Atlanta agents enter the same listing in both FMLS and Georgia MLS. Your assistant prepares both entries for your approval and keeps price and status changes the same in each.',
        'faq' => ['Can your assistant make cold calls for me in Georgia?', 'No. Georgia does not let support staff contact the public to find prospects. Your assistant can prepare your list, book the appointments you win and log every call.'],
    ],

    'new-york' => [
        'city' => 'New York',
        'title' => 'New York Real Estate Virtual Assistant for Agents',
        'zone' => 'Eastern Time',
        'mls' => 'OneKey MLS, REBNY RLS or your own',
        'photo' => 'Images/bg/cities/new-york.webp',
        'intro' => 'Remote support for New York agents and teams, from the five boroughs and Long Island to the Hudson Valley and upstate.',
        'dates_title' => 'New York disclosures your assistant tracks',
        'dates_text' => 'In New York, the paperwork starts with the first real conversation. Your assistant makes sure each form is ready before you need it.',
        'dates' => [
            ['First contact', 'Fair housing notice', 'Buyers, sellers, tenants and landlords must all get this notice at the first substantive contact. Signed copies are kept for at least 3 years.', 'Prepares the form for each new client and files the signed copy.'],
            ['Before you list', 'Agency disclosure', 'On most homes, a seller must get the agency disclosure form before signing a listing agreement.', 'Adds it to your listing packet and checks for the signature.'],
            ['Before signing', 'Property condition statement', 'The seller must deliver this statement before the buyer signs. The old $500 credit for skipping it is gone.', 'Requests it at listing time and records when the buyer received it.'],
        ],
        'source' => ['New York Real Property Law section 443, with 19 NYCRR 175.28 and the State Bar\'s summary of the disclosure law', 'https://nysenate.gov/legislation/laws/RPP/443'],
        'rules' => [
            'text' => 'New York publishes a list of office tasks an unlicensed assistant may do. The licensed broker supervises the work.',
            'can' => ['Answer phones, forward calls and take messages', 'Schedule showings for you', 'Follow up on loan commitments', 'Assemble closing documents', 'Write ads and type contract forms for broker approval'],
            'licensed' => ['Showing property, negotiating and other work that needs a license', 'Approving ads and contract forms', 'Prospecting calls are not on the list, so we check with your broker first'],
            'source' => ['New York Department of State, Unlicensed Real Estate Assistants', 'https://dos.ny.gov/unlicensed-real-estate-assistants'],
        ],
        'local_title' => 'Co-ops, condos and houses',
        'local' => 'A co-op sale can need a full board package, while a house upstate needs something very different. Your assistant keeps a separate checklist for each type, so you always know which papers are missing.',
        'faq' => ['Can your assistant put together a board package?', 'Your assistant can collect the documents, check them against the building\'s list and put them in order. You review the package before it goes to the managing agent.'],
    ],

];
