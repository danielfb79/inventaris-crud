<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gedung extends Model
{
    protected $table = 'setup_gedung';
    protected $primaryKey = 'id_gedung';
    protected $fillable = [
        'kode_gedung',
        'nama_gedung'
    ];
    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }
}
