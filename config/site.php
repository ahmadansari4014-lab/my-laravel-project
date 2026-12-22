<?php

/*
|--------------------------------------------------------------------------
| Website content you can fill in later
|--------------------------------------------------------------------------
|
| Anything left as null (or an empty list) is simply hidden on the site, so
| nothing fake or half-finished ever shows. Fill a value in, deploy, and the
| matching section appears.
|
*/

return [

    // Online booking page (Calendly, Google Calendar appointment page, etc.).
    // When set, "Book a call" buttons open it and the Contact page shows it.
    // When null, those buttons go to the Contact page form instead.
    'booking_url' => null,

    // Referral offer (/refer-an-agent). The page and its links stay hidden while
    // 'reward' is null. 'reward' completes "Refer an agent, get ...".
    'referral' => [
        'reward' => null,
        'when' => 'We send it once the agent you referred becomes a paying client.',
    ],

    'office_hours' => [
        'days' => 'Monday to Friday',
        'time' => '9:00 AM to 6:00 PM',
        // Shown after the hours. We work whichever US time zone the client is in.
        'timezone' => 'in your US time zone (ET, CT, MT or PT)',
        'weekend' => 'Weekend support by email.',
    ],

    // Public review profiles. Each one shows as a badge that links out, so
    // visitors can check the reviews themselves. Only add real profiles.
    // Example: ['name' => 'Google', 'url' => 'https://g.page/r/...', 'rating' => '4.9', 'count' => 37]
    'review_profiles' => [],

    // Short facts shown on the About page. Keep them true and checkable.
    'stats' => [
        ['value' => '2018', 'label' => 'Year established'],
        ['value' => '150+', 'label' => 'Active clients'],
        ['value' => 'US LLC', 'label' => 'Registered in New Mexico'],
        ['value' => 'No lock-in', 'label' => 'Month-to-month plans'],
    ],

    // Team members for the About page. Photos go in public/Images/team/.
    // Example: ['name' => 'Ahmad Ansari', 'role' => 'Founder and CEO', 'photo' => 'Images/team/ahmad.jpg']
    'team' => [],

    /*
    | Real office photos for the "Inside Cloud Dextra" page (/inside-clouddextra).
    | Put files in public/Images/office/. Real photos only: visitors take these as
    | our own office and team, so never add stock photos here. No client names on
    | screens. The gallery stays hidden while its list is empty.
    | Gallery example: ['photo' => 'Images/office/team.jpg', 'caption' => 'The team together']
    */
    'office' => [
        'hero' => null,   // wide photo behind the page title
        'gallery' => [],  // 4 photos look best: wide team, desk, training, meeting room
        'day' => null,    // photo beside "A day in the life"
    ],

    /*
    | Tracking and verification. Leave null until you have them.
    | ga4_id looks like 'G-XXXXXXXXXX'. search_console is the content of the
    | google-site-verification meta tag Search Console gives you.
    */
    'ga4_id' => null,
    'search_console' => '53VW7JGJuPZBK4qz8wIwqDy7gXQat1Xfq-u-kJETUiU',

    /*
    | Homepage intro video (YouTube, Vimeo or Google Drive link). Hidden while null.
    */
    'intro_video' => null,

    /*
    | Founder note on the About page. Hidden while 'name' is null.
    | 'photo' is a path under public/, e.g. 'Images/team/founder.jpg'.
    */
    'founder' => [
        'name' => null,
        'role' => 'Founder & CEO',
        'photo' => null,
        'note' => null,
    ],

    /*
    | Pricing. Leave 'price' as null to show "Custom quote" instead of a number.
    | 'unit' is shown after the price, e.g. '/month' or '/file'.
    */
    'pricing' => [
        'plans' => [
            [
                'name' => 'Part-time assistant',
                'hours' => 'About 80 hours a month',
                'price' => null,
                'unit' => '/month',
                'featured' => false,
                'includes' => [
                    'One dedicated assistant',
                    'Account manager oversight',
                    'Works inside your CRM and tools',
                    'Weekly progress update',
                ],
            ],
            [
                'name' => 'Full-time assistant',
                'hours' => 'About 160 hours a month',
                'price' => null,
                'unit' => '/month',
                'featured' => true,
                'includes' => [
                    'Everything in part-time',
                    'Covers your full US business day',
                    'Lead follow-up and CRM every day',
                    'Weekly report on time and results',
                ],
            ],
            [
                'name' => 'Transaction coordination',
                'hours' => 'Per file, contract to close',
                'price' => null,
                'unit' => '/file',
                'featured' => false,
                'includes' => [
                    'Timeline and deadline tracking',
                    'Lender, title and agent follow-up',
                    'Signatures and document collection',
                    'No monthly commitment',
                ],
            ],
        ],
        // Optional yearly comparison, e.g. ['in_house' => '$45,000', 'clouddextra' => '$18,000'].
        'comparison' => null,
    ],

];
