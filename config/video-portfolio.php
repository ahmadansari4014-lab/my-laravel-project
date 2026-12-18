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
| path for its preview). The three files in public/videos/portfolio are
| copies with the client's branding cut out.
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
        ['title' => 'Cinematic Listing Spotlight', 'category' => 'cinematic', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/163tI4WmVCLc-fhbJK9U3lm9MwBYcdTcY/view'],
        ['title' => 'Cinematic Home Transformation', 'category' => 'cinematic', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/1fSo3bKXld2efdiEoac6dACpd8ZwWiCme/view'],
        ['title' => 'Luxury Estate Cinematic Experience', 'category' => 'cinematic', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/1bE82yCIo5x2qouAysgK4_BPihcNxWYKB/view'],
        ['title' => 'Modern Home Cinematic Walkthrough', 'category' => 'walkthrough', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/1MJsP3yfcb9B2Y7G4UUoZW6bJM6LtEhWC/view'],
        ['title' => 'Immersive Real Estate Visual Tour', 'category' => 'walkthrough', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/1sLP0tiLmx39qPCQsJfoKpBnc0-QB2AH3/view'],
        ['title' => 'Virtual Motion Property Experience', 'category' => 'drone', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/1sQVDgusn8FrKNaT1zxGrR7n0nrW2JlSj/view'],
        ['title' => 'Speed Ramp Listing Video', 'category' => 'effects', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/1eYOG-eeVYLuw8AedcdLu32nNIPAnrT3v/view'],
        ['title' => 'Virtual Staging Video', 'category' => 'effects', 'vertical' => true, 'url' => 'https://drive.google.com/file/d/1ctPDE38-OkbkpOOkIqa_eKBspZeoRgk5/view'],
        ['title' => 'Paid Ad Campaign', 'category' => 'marketing', 'vertical' => true, 'file' => 'videos/portfolio/paid-ad-campaign.mp4', 'poster' => 'videos/portfolio/paid-ad-campaign.jpg'],
        ['title' => 'Service Area Video', 'category' => 'marketing', 'vertical' => true, 'file' => 'videos/portfolio/service-area.mp4', 'poster' => 'videos/portfolio/service-area.jpg'],
        ['title' => 'Talking Head Video', 'category' => 'marketing', 'vertical' => true, 'file' => 'videos/portfolio/talking-head.mp4', 'poster' => 'videos/portfolio/talking-head.jpg'],
    ],

    // Same clip before and after editing. Example:
    // 'before_after' => ['before' => 'https://youtu.be/RAW_ID', 'after' => 'https://youtu.be/EDIT_ID'],
    'before_after' => null,

    // e.g. '48 hours'. Shown in the hero and "How it works" when set.
    'turnaround' => null,

    // e.g. ['quote' => '...', 'name' => 'Jane Doe', 'company' => 'Keller Williams, Austin TX']
    'testimonial' => null,

];
