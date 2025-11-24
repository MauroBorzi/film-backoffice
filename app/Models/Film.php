<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $fillable = ['title', 'description', 'year', 'cover'];

    // aggiungiamo l'URL della cover direttamente
    protected $appends = ['cover_url'];

    public function getCoverUrlAttribute()
    {
        return $this->cover ? asset('storage/' . $this->cover) : null;
    }

    // relazione N-N con i generi
    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }
}
