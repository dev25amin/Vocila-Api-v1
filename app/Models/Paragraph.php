<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paragraph extends Model
{
    use HasFactory;

    protected $table = 'paragraphs';

    protected $fillable = [
        'text_id',
        'title_fr',
        'title_ar',
        'subtitle_fr',
        'subtitle_ar',
        'paragraphs',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'paragraphs' => 'array',
    ];

    public function text()
    {
        return $this->belongsTo(Text::class);
    }

    public function getFormattedParagraphs()
    {
        $formatted = [];
        $paragraphs = $this->paragraphs ?? [];

        foreach ($paragraphs as $section) {
            foreach ($section as $sentence) {
                $formatted[] = [
                    'id' => $sentence['id'] ?? '',
                    'phraseFR' => $sentence['phraseFR'] ?? '',
                    'phraseAR' => $sentence['phraseAR'] ?? '',
                    'grammarDetails' => $sentence['grammarDetails'] ?? []
                ];
            }
        }

        return $formatted;
    }

}
