<?php

/*
|--------------------------------------------------------------------------
| Real Estate Services
|--------------------------------------------------------------------------
|
| Content for /real-estate-virtual-assistants and each service detail page
| (/real-estate-virtual-assistants/{slug}). 'core' => true services appear
| as large cards at the top; the rest appear under "More Services".
| 'mock' picks the illustration in resources/views/partials/re-mockups.
|
| Video Editing: add client videos to 'videos' to show them on that page.
| Each entry: ['title' => '...', 'url' => 'https://www.youtube.com/embed/VIDEO_ID']
| (YouTube/Vimeo embed URL) or ['title' => '...', 'file' => 'videos/clip.mp4']
| (a file placed in public/videos). Only add videos the client has approved.
|
*/

return [

    'social-media-management' => [
        'core' => true,
        'mock' => 'social',
        'title' => 'Social Media Management',
        'seo_title' => 'Social Media Management for Realtors',
        'short' => 'Consistent, on-brand posts that keep you top of mind with buyers and sellers.',
        'description' => 'Your assistant plans, designs and schedules your social media so you post consistently without spending your evenings on it. Content is built around your listings, your market and your brand, and every post goes out on schedule.',
        'includes' => ['Monthly content calendar', 'Just Listed / Just Sold / Open House graphics', 'Captions and hashtags', 'Scheduling on Instagram, Facebook and LinkedIn', 'Replying to comments and messages', 'Monthly performance summary'],
        'process' => [
            ['Brand and market review', 'We study your brand, listings, market and the accounts that already do well near you.'],
            ['Monthly content calendar', 'You get a calendar of posts, Reels and stories to approve before anything goes out.'],
            ['Design, edit and schedule', 'Graphics, videos and captions are made and scheduled on Instagram, Facebook and LinkedIn.'],
            ['Engage and report', 'We reply to comments and messages and send a monthly summary of reach, followers and leads.'],
        ],
    ],

    'backend-operations' => [
        'core' => true,
        'mock' => 'calendar',
        'title' => 'Backend Operations',
        'short' => 'Inbox, calendar, documents and daily admin handled so nothing slips.',
        'description' => 'The day-to-day admin that keeps your business running: inbox, calendar, paperwork and follow-ups. Your assistant works in your tools, keeps your schedule tight and gives you a clear daily update.',
        'includes' => ['Inbox and calendar management', 'Showing and appointment scheduling', 'Document preparation and filing', 'Vendor and client coordination', 'Daily task list and reminders', 'Expense and receipt tracking'],
        'process' => [
            ['Map your daily admin', 'We list every recurring task in your inbox, calendar and files.'],
            ['Write checklists', 'Each task gets a written checklist you approve, so it is done your way.'],
            ['Daily handling', 'Your assistant works the list every business day inside your tools.'],
            ['Daily recap', 'You get an end-of-day note of what was done and what needs you.'],
        ],
    ],

    'crm-management' => [
        'core' => true,
        'mock' => 'crm',
        'title' => 'CRM Management',
        'short' => 'A clean, up-to-date CRM where every lead sits in the right stage.',
        'description' => 'A CRM only works when it is kept up to date. Your assistant sets up your pipeline, cleans your contacts and keeps notes, tags and follow-up tasks current, so you always know who to call next.',
        'includes' => ['Pipeline and stage set-up', 'Contact import, clean-up and de-duplication', 'Tags, notes and follow-up tasks', 'Automated follow-up sequences', 'Lead source tracking', 'Weekly pipeline report'],
        'process' => [
            ['CRM audit', 'We review your contacts, stages, tags and lead sources.'],
            ['Clean and organize', 'Duplicates are merged, contacts tagged and every lead put in the right stage.'],
            ['Set up follow-up', 'Routing rules, tasks and drip sequences are built so no lead goes quiet.'],
            ['Weekly pipeline report', 'You see new leads, follow-ups done and appointments set.'],
        ],
    ],

    'cold-calling' => [
        'core' => true,
        'mock' => 'dialer',
        'title' => 'Cold Calling & ISA',
        'seo_title' => 'Real Estate ISA and Cold Calling Services',
        'short' => 'Prospecting calls that turn lists into booked appointments on your calendar.',
        'description' => 'Your inside sales assistant calls your leads and prospect lists, qualifies interest and books appointments directly on your calendar. Calls follow US rules: numbers are checked against the Do Not Call list and opt-outs are honored.',
        'includes' => ['Calling expired, FSBO, past-client and sphere lists', 'Lead qualification with your script', 'Appointment booking on your calendar', 'Do Not Call list checks', 'Call notes logged in your CRM', 'Daily calling report'],
        'process' => [
            ['Lists and script', 'We agree on the lists to call and refine your script together.'],
            ['Compliance checks', 'Numbers are checked against the Do Not Call list before any call.'],
            ['Daily calling', 'Your ISA calls, qualifies and books appointments on your calendar.'],
            ['Notes and report', 'Every call is logged in your CRM, with a daily calling report.'],
        ],
    ],

    'mls-listing-management' => [
        'core' => true,
        'mock' => 'listing',
        'title' => 'MLS Listing Management',
        'short' => 'Listings entered accurately, kept updated and supported from launch to sold.',
        'description' => 'Your assistant prepares and maintains your listings so they go live quickly and stay accurate, and keeps sellers informed with regular updates.',
        'includes' => ['MLS listing input and updates', 'Listing descriptions and photo ordering', 'Scheduling photographers and showings', 'Showing feedback collection', 'Price change and status updates', 'Weekly seller reports'],
        'process' => [
            ['Listing intake', 'You send the details once, and we collect photos, disclosures and notes.'],
            ['Input and review', 'We enter the listing and you approve it before it goes live.'],
            ['Keep it updated', 'Price changes, status updates, showings and feedback are handled.'],
            ['Seller reports', 'Your sellers get a weekly update you can forward.'],
        ],
    ],

    'transaction-coordination' => [
        'core' => true,
        'mock' => 'transaction',
        'title' => 'Transaction Coordination',
        'seo_title' => 'Real Estate Transaction Coordinator Services',
        'short' => 'Every deadline tracked from accepted offer to closing day.',
        'description' => 'From signed contract to closing, your coordinator tracks each date and document, keeps everyone on the same page and updates your clients, so deals close smoothly.',
        'includes' => ['Contract-to-close timeline tracking', 'Coordination with lender, title and the other agent', 'Collecting signatures and documents', 'Inspection and appraisal scheduling', 'Client status updates', 'Closing checklist and file completion'],
        'process' => [
            ['Open the file', 'We set up the timeline from the accepted offer.'],
            ['Track every deadline', 'Inspection, appraisal, financing and closing dates are tracked.'],
            ['Coordinate everyone', 'Lender, title, the other agent and your client are kept up to date.'],
            ['Close and archive', 'Signatures, documents and the closing checklist are completed.'],
        ],
    ],

    'video-editing' => [
        'core' => true,
        'mock' => 'video',
        'title' => 'Video Editing',
        'short' => 'Listing tours, Reels and market updates edited and ready to post.',
        'description' => 'Send your raw clips and get back polished videos sized for each platform: listing tours, short Reels, client stories and market updates, with captions, music and your branding.',
        'includes' => ['Listing tour videos', 'Reels, TikTok and Shorts editing', 'Captions and on-screen text', 'Branded intros and outros', 'Music and color correction', 'Sizing for every platform'],
        'process' => [
            ['Send your footage', 'Share raw clips through Google Drive or Dropbox, plus your branding.'],
            ['First cut', 'We edit, add music, captions and color, sized for each platform.'],
            ['Your feedback', 'You review and request changes before anything is final.'],
            ['Final delivery', 'You get ready-to-post files for Reels, TikTok, Shorts and YouTube.'],
        ],
        'videos' => [
            // ['title' => 'Listing tour', 'url' => 'https://www.youtube.com/embed/VIDEO_ID'],
        ],
    ],

    'email-marketing' => [
        'core' => true,
        'mock' => 'email',
        'title' => 'Email Marketing',
        'short' => 'Newsletters and drip campaigns that keep your database warm.',
        'description' => 'Stay in touch with your whole database without writing every email yourself. Your assistant writes, designs and sends newsletters and follow-up campaigns, and tracks who engages.',
        'includes' => ['Monthly newsletters', 'New listing and open house emails', 'Drip campaigns for new leads', 'List segmentation and clean-up', 'Unsubscribe and compliance handling', 'Open and click reporting'],
        'process' => [
            ['List and goals', 'We clean your list and agree who gets which emails.'],
            ['Write and design', 'Newsletters and drip emails are written in your voice and approved by you.'],
            ['Send and automate', 'Campaigns go out on schedule, and drips run on their own.'],
            ['Monthly results', 'You see opens, clicks and replies, and we adjust what is next.'],
        ],
    ],

    'website-management' => [
        'core' => false,
        'mock' => 'website',
        'title' => 'Website Design & Management',
        'short' => 'A fast, professional agent website that turns visitors into leads.',
        'description' => 'We build new agent websites or take over your existing one: updates, listings, lead forms and speed, so your site keeps working for you.',
        'includes' => ['New website design', 'Updates to your existing site', 'Listing and IDX pages', 'Lead capture forms', 'Speed and security maintenance', 'Monthly backups'],
        'process' => [
            ['Discovery call', 'We go over your goals, your market and the sites you like.'],
            ['Design and build', 'You approve the layout, then we build pages, listings and lead forms.'],
            ['Launch', 'We test speed, mobile view and forms, then connect your CRM.'],
            ['Ongoing care', 'Updates, backups and security checks are handled every month.'],
        ],
    ],

    'seo' => [
        'core' => false,
        'mock' => 'seo',
        'title' => 'SEO Management',
        'short' => 'Help local buyers and sellers find your website on Google.',
        'description' => 'Improve how your website shows up in local search with keyword research, on-page improvements, content and citations. Rankings depend on many factors, so we report progress monthly.',
        'includes' => ['Local keyword research', 'On-page SEO fixes', 'Neighborhood and blog content', 'Local citations', 'Technical SEO checks', 'Monthly ranking report'],
        'process' => [
            ['SEO audit', 'We check your site speed, pages and current Google rankings, and your competitors.'],
            ['Keyword plan', 'We pick the local searches buyers and sellers use, such as neighborhood and city terms.'],
            ['On-page fixes and content', 'Titles, pages and neighborhood or blog content are improved, and local citations are built.'],
            ['Monthly ranking report', 'You see where you rank and what we do next. Rankings take time and depend on many factors.'],
        ],
    ],

    'google-business-profile' => [
        'core' => false,
        'mock' => 'gmb',
        'title' => 'Google Business Profile',
        'short' => 'An optimized, active Google profile that wins local trust.',
        'description' => 'Your Google Business Profile is often the first thing local clients see. We optimize it and keep it active with posts, photos and review replies.',
        'includes' => ['Profile set-up and optimization', 'Weekly Google posts', 'Photo updates', 'Review requests and replies', 'Q&A management', 'Monthly insights summary'],
        'process' => [
            ['Profile review', 'We check categories, services, hours and photos.'],
            ['Optimize', 'The profile is completed and matched to your website and listings.'],
            ['Keep it active', 'Weekly posts, new photos and replies to every review.'],
            ['Monthly insights', 'You see calls, direction requests and views from Google.'],
        ],
    ],

    'lead-capture' => [
        'core' => false,
        'mock' => 'form',
        'title' => 'Lead Capture & Follow-Up',
        'seo_title' => 'Real Estate Lead Follow-Up Services for Agents',
        'short' => 'Forms and landing pages that capture leads, plus fast follow-up.',
        'description' => 'Landing pages and forms such as home valuation and buyer guides capture new leads, and your assistant follows up fast and adds them to your CRM.',
        'includes' => ['Home valuation and buyer landing pages', 'Lead forms connected to your CRM', 'Same-day follow-up', 'Re-engaging past and cold leads', 'Appointment booking', 'Lead source reporting'],
        'process' => [
            ['Pick the offer', 'Home valuation, buyer guide or a neighborhood page, based on your market.'],
            ['Build the page', 'Landing pages and forms are built and connected to your CRM.'],
            ['Fast follow-up', 'Your assistant follows up with every new lead the same day.'],
            ['Track the source', 'You see which pages and ads bring leads that book appointments.'],
        ],
    ],

];
