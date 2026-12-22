<?php

/*
|--------------------------------------------------------------------------
| Pages for each type of client (/for/{slug})
|--------------------------------------------------------------------------
|
| 'handoffs' pairs a problem with what the assistant does about it.
| 'services' lists slugs from config/real-estate-services.php.
|
*/

return [

    'solo-agents' => [
        'name' => 'Solo agents',
        'title' => 'A Virtual Assistant for Solo Real Estate Agents',
        'meta' => 'A dedicated virtual assistant for solo real estate agents: lead replies, CRM, listings, paperwork and social media handled in your US business hours.',
        'photo' => 'Images/bg/sections/laptop.webp',
        'intro' => 'You are the agent, the marketer and the back office. Hand off the back office first, and get your evenings back.',
        'problem_title' => 'What a one-person business runs into',
        'handoffs' => [
            ['A lead comes in while you are at a showing', 'Your assistant replies, asks the first questions and books a time on your calendar.'],
            ['The CRM only gets updated on Sunday night', 'Calls, notes and stages are logged each day, so Monday starts with a clear call list.'],
            ['Social media goes quiet whenever you get busy', 'A month of posts is planned ahead and scheduled once you approve it.'],
            ['Paperwork follows you home', 'Dates are tracked, signatures chased and documents filed during the day.'],
        ],
        'plan_title' => 'What to hand off first',
        'plan' => [
            ['Week 1', 'Inbox, calendar and new leads', 'The tasks that interrupt you most go first.'],
            ['Week 2', 'CRM clean-up', 'Duplicates merged, old leads tagged and follow-up tasks set.'],
            ['Weeks 3 and 4', 'Listings and social media', 'Add these once the daily work runs without you.'],
        ],
        'services' => ['lead-capture', 'crm-management', 'backend-operations', 'social-media-management', 'transaction-coordination'],
        'faqs' => [
            ['Do I have enough work for an assistant?', 'You do not need a full-time workload. Part-time support is about 80 hours a month, and we help you list the tasks on a free strategy call.'],
            ['I have never delegated before. Where do I start?', 'Start with one task you repeat every day. We write the steps down with you, and you approve them before your assistant takes over.'],
        ],
    ],

    'real-estate-teams' => [
        'name' => 'Real estate teams',
        'title' => 'Virtual Assistants for Real Estate Teams',
        'meta' => 'Virtual assistant support for real estate teams: lead routing, one clean pipeline, showing schedules, listings and weekly numbers for the team leader.',
        'photo' => 'Images/bg/sections/meetings.webp',
        'intro' => 'More agents means more leads, more calendars and more places for things to slip. Give the whole team one person who keeps it all moving.',
        'problem_title' => 'Where teams lose time',
        'handoffs' => [
            ['Nobody is sure who owns a new lead', 'Your assistant assigns each lead by your rules and checks that the agent has made contact.'],
            ['Every agent uses the CRM differently', 'One set of stages and tags, checked daily, so the pipeline means the same thing for everyone.'],
            ['Showings clash across calendars', 'One person books, confirms and collects feedback for the whole team.'],
            ['The leader spends Friday building reports', 'New leads, follow-ups, appointments and deals under contract arrive in one weekly summary.'],
        ],
        'plan_title' => 'How we set up a team',
        'plan' => [
            ['First', 'Agree the rules', 'Who gets which leads, how fast they should respond and what each stage means.'],
            ['Next', 'Clean the pipeline', 'Every open lead gets an owner, a stage and a next step.'],
            ['Then', 'Run it daily', 'Your assistant keeps to the rules and tells the team leader what is stuck.'],
        ],
        'services' => ['crm-management', 'lead-capture', 'cold-calling', 'mls-listing-management', 'transaction-coordination', 'social-media-management'],
        'faqs' => [
            ['Can one assistant support several agents?', 'Yes. Start with one shared assistant and a clear order of priorities. If the task list outgrows the hours, you can add more.'],
            ['Who tells the assistant what to do?', 'Usually the team leader or operations manager sets priorities, so your agents do not compete for time. Your account manager keeps the plan on track.'],
        ],
    ],

    'brokerages' => [
        'name' => 'Brokerages',
        'title' => 'Back-Office Support for Real Estate Brokerages',
        'meta' => 'Shared back-office support for real estate brokerages: transaction files, listing input, agent marketing requests and onboarding admin, without adding local headcount.',
        'photo' => 'Images/bg/sections/floor.webp',
        'intro' => 'Give your agents a back office they can rely on, with files prepared the same way every time and one point of contact for you.',
        'problem_title' => 'What slows a brokerage down',
        'handoffs' => [
            ['Transaction files arrive incomplete', 'Your assistant checks each file against your checklist and chases what is missing before it reaches your reviewer.'],
            ['Listing requests pile up at month end', 'Agents send one form. Listings are entered and returned for approval in order.'],
            ['Marketing requests go to whoever is free', 'Flyers, posts and listing videos go through one queue, using your brand kit.'],
            ['New agents wait days to get set up', 'Accounts, profiles, email signatures and starter templates follow a written checklist.'],
        ],
        'plan_title' => 'How we start with a brokerage',
        'plan' => [
            ['First', 'Choose one process', 'Transaction files or listing input are good places to begin.'],
            ['Next', 'Pilot with a few agents', 'We refine the checklist with them before opening it to the office.'],
            ['Then', 'Open it to everyone', 'Add processes and hours as more agents use the service.'],
        ],
        'services' => ['transaction-coordination', 'mls-listing-management', 'backend-operations', 'social-media-management', 'video-editing', 'website-management'],
        'faqs' => [
            ['Does the assistant review files for compliance?', 'No. Your assistant prepares and completes files against your checklist. Your broker or compliance officer makes the review decision.'],
            ['How is access controlled?', 'Access is limited to what the tasks need, shared through a password manager, and you can remove it at any time. Every account is covered by an NDA.'],
        ],
    ],

    'property-managers' => [
        'name' => 'Property managers',
        'title' => 'Virtual Assistants for Property Managers',
        'meta' => 'Virtual assistant support for property managers: maintenance requests logged, vendors scheduled, rental listings updated and owner updates prepared.',
        'photo' => 'Images/bg/security.jpg',
        'intro' => 'Tenants, owners and vendors all need an answer today. Your assistant keeps requests moving, so you can deal with the ones that need you.',
        'problem_title' => 'A normal day in property management',
        'handoffs' => [
            ['Repair requests arrive by email, text and voicemail', 'Each one is logged in your system, marked by urgency under your rules and sent to the right vendor.'],
            ['Vendors do not confirm', 'Your assistant schedules the visit, confirms access with the tenant and follows up until the job is closed.'],
            ['Vacant units have old listings', 'Photos, rent and availability are kept current, and showing requests go straight to your calendar.'],
            ['Owners ask what is happening', 'Monthly updates are drafted from your records for you to check and send.'],
        ],
        'plan_title' => 'What to hand off first',
        'plan' => [
            ['Week 1', 'The shared inbox', 'Every message is sorted, answered from your templates or passed to you.'],
            ['Week 2', 'Maintenance tracking', 'One list of open jobs, with the vendor, date and status.'],
            ['Weeks 3 and 4', 'Lease dates and owner updates', 'Renewals are flagged early and owner reports are drafted on schedule.'],
        ],
        'services' => ['backend-operations', 'lead-capture', 'crm-management', 'website-management', 'email-marketing', 'google-business-profile'],
        'faqs' => [
            ['Can the assistant approve tenants or repairs?', 'No. Your assistant gathers the information and prepares it. Approvals, tenant decisions and anything that needs a license stay with you.'],
            ['What about emergencies at night?', 'Your assistant works your US business hours. Keep your emergency line for nights and weekends, and your assistant will pick up the follow-up the next business day.'],
        ],
    ],

];
