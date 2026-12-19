<?php

namespace App\Models;

use App\Models\Concerns\CmsModel;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use CmsModel;

    /** Matches watch, youtu.be, shorts, embed and live links; captures the 11-char video ID. */
    public const YOUTUBE_PATTERN = '~^(?:https?://)?(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~i';

    protected $fillable = ['youtube_url', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function getYoutubeIdAttribute(): ?string
    {
        return preg_match(self::YOUTUBE_PATTERN, trim((string) $this->youtube_url), $m) ? $m[1] : null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return $this->youtube_id ? 'https://www.youtube-nocookie.com/embed/'.$this->youtube_id.'?rel=0' : null;
    }

    public function getThumbnailAttribute(): ?string
    {
        return $this->youtube_id ? 'https://i.ytimg.com/vi/'.$this->youtube_id.'/hqdefault.jpg' : null;
    }
}
