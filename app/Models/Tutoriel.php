<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutoriel extends Model
{
    protected $fillable = ['titre', 'description', 'categorie', 'youtube_id', 'ordre', 'actif'];

    // Extrait l'identifiant depuis n'importe quel lien YouTube
    public static function extraireId(string $url): ?string
    {
        if (preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }
        return preg_match('/^[A-Za-z0-9_-]{11}$/', $url) ? $url : null;
    }

    public function getMiniatureAttribute(): string
    {
        return "https://i.ytimg.com/vi/{$this->youtube_id}/hqdefault.jpg";
    }
}