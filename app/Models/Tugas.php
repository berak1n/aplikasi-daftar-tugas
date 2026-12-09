<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = ['user_id', 'judul', 'prioritas', 'tenggat', 'selesai'];

    protected function casts(): array
    {
        return [
            'selesai' => 'boolean',
            'tenggat' => 'date',
        ];
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}