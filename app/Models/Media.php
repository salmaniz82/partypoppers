<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $guarded = [];

    public function user() { return $this->belongsTo(User::class); }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function getAssetPathAttribute(): string
    {
        return 'storage/'.$this->path;
    }
}
