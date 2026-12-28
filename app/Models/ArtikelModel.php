<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtikelModel extends Model
{
    protected $table            = 'artikel';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'meta_title',
        'meta_description',
        'is_published',
        'published_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Scope artikel yang sudah terbit.
     */
    public function published(): self
    {
        return $this->where('is_published', 1)
            ->where('published_at <=', date('Y-m-d H:i:s'));
    }

    public static function excerptOf(array $article, int $length = 170): string
    {
        $text = trim((string) ($article['excerpt'] ?? ''));

        if ($text === '') {
            $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($article['content'] ?? ''))));
        }

        if (mb_strlen($text) > $length) {
            $text = rtrim(mb_substr($text, 0, $length - 1)) . '…';
        }

        return $text;
    }
}
