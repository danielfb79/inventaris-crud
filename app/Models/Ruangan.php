<?php

namespace App\Models;

use App\Models\Gedung;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $table = "setup_ruangan";
    protected $primaryKey = "id_ruangan";
    protected $fillable = [
        "kode_ruangan",
        "nama_ruangan",
        "jenis_ruangan",
        "id_gedung"
    ];
    public function gedungs(): HasMany
    {
        return $this->hasMany(Gedung::class);
    }
    
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
