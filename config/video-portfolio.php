<?php

/*
|--------------------------------------------------------------------------
| Video editing portfolio (/video-editing-portfolio)
|--------------------------------------------------------------------------
|
| Paste normal share links: YouTube, Vimeo or Google Drive (the Drive file
| must be shared as "Anyone with the link"). They are turned into players
| automatically. An MP4 placed in public/videos can be used with
| 'file' => 'videos/clip.mp4' instead of 'url' (add 'poster' => an image
| path for its preview). The files in public/videos/portfolio are
| copies with the client's logo, team name, contact details and end-screen
| calls to action (CTA) cut out.
|
| 'vertical' => true for 9:16 videos (Reels, TikTok, Shorts), false for
| wide 16:9 videos. Anything left empty or null is hidden on the page.
| Only add videos the client has agreed to show.
|
*/

return [

    // Big video at the top of the page (16:9).
    // Hidden for now: the Listing Presentation video shows a client's branding.
    'showreel' => null,

    // Gallery filter pills. A category only shows when it has videos.
    'categories' => [
        'cinematic' => 'Cinematic Listings',
        'walkthrough' => 'Walkthrough Tours',
        'drone' => 'Drone & Aerial',
        'effects' => 'Virtual Staging & Effects',
        'marketing' => 'Ads & Agent Marketing',
    ],

    'videos' => [
        ['title' => 'Cinematic Listing Spotlight', 'category' => 'cinematic', 'vertical' => true, 'file' => 'videos/portfolio/cinematic-listing-spotlight.mp4', 'poster' => 'videos/portfolio/cinematic-listing-spotlight.jpg'],
        ['title' => 'Cinematic Home Transformation', 'category' => 'cinematic', 'vertical' => true, 'file' => 'videos/portfolio/cinematic-home-transformation.mp4', 'poster' => 'videos/portfolio/cinematic-home-transformation.jpg'],
        ['title' => 'Luxury Estate Cinematic Experience', 'category' => 'cinematic', 'vertical' => true, 'file' => 'videos/portfolio/luxury-estate-cinematic-experience.mp4', 'poster' => 'videos/portfolio/luxury-estate-cinematic-experience.jpg'],
        ['title' => 'Modern Home Cinematic Walkthrough', 'category' => 'walkthrough', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/1MJsP3yfcb9B2Y7G4UUoZW6bJM6LtEhWC/view'],
        ['title' => 'Immersive Real Estate Visual Tour', 'category' => 'walkthrough', 'vertical' => true, 'file' => 'videos/portfolio/immersive-real-estate-visual-tour.mp4', 'poster' => 'videos/portfolio/immersive-real-estate-visual-tour.jpg'],
        ['title' => 'Virtual Motion Property Experience', 'category' => 'drone', 'vertical' => true, 'file' => 'videos/portfolio/virtual-motion-property-experience.mp4', 'poster' => 'videos/portfolio/virtual-motion-property-experience.jpg'],
        ['title' => 'Speed Ramp Listing Video', 'category' => 'effects', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/1eYOG-eeVYLuw8AedcdLu32nNIPAnrT3v/view'],
        ['title' => 'Virtual Staging Video', 'category' => 'effects', 'vertical' => true, 'file' => 'videos/portfolio/virtual-staging-video.mp4', 'poster' => 'videos/portfolio/virtual-staging-video.jpg'],
        ['title' => 'Paid Ad Campaign', 'category' => 'marketing', 'vertical' => true, 'file' => 'videos/portfolio/paid-ad-campaign.mp4', 'poster' => 'videos/portfolio/paid-ad-campaign.jpg'],
        ['title' => 'Service Area Video', 'category' => 'marketing', 'vertical' => true, 'file' => 'videos/portfolio/service-area.mp4', 'poster' => 'videos/portfolio/service-area.jpg'],
    ],

    // Same clip before and after editing. Example:
    // 'before_after' => ['before' => 'https://youtu.be/RAW_ID', 'after' => 'https://youtu.be/EDIT_ID'],
    'before_after' => null,

    // e.g. '48 hours'. Shown in the hero and "How it works" when set.
    'turnaround' => null,

    // e.g. ['quote' => '...', 'name' => 'Jane Doe', 'company' => 'Keller Williams, Austin TX']
    'testimonial' => null,

];
