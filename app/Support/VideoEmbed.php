<?php

namespace App\Support;

class VideoEmbed
{
    /**
     * Turn a normal share link into an embeddable player URL.
     * Supports YouTube (watch, youtu.be, shorts, embed), Vimeo and Google Drive.
     * Returns null when the link is not one of those.
     */
    public static function url(?string $link): ?string
    {
        if (! $link) {
            return null;
        }

        $link = trim($link);

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $link, $m)) {
            return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)(?:/([A-Za-z0-9]+))?~', $link, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1] . (isset($m[2]) ? '?h=' . $m[2] : '');
        }

        if (preg_match('~drive\.google\.com/(?:file/d/|open\?id=)([A-Za-z0-9_-]+)~', $link, $m)) {
            return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
        }

        return null;
    }

    /** Preview image for YouTube and Google Drive links, shown while the player loads. */
    public static function thumbnail(?string $link): ?string
    {
        if ($link && preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $link, $m)) {
            return 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg';
        }

        if ($link && preg_match('~drive\.google\.com/(?:file/d/|open\?id=)([A-Za-z0-9_-]+)~', $link, $m)) {
            return 'https://drive.google.com/thumbnail?id=' . $m[1] . '&sz=w800';
        }

        return null;
    }
}
