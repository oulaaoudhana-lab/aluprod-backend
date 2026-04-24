<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialMovement extends Model
{
    use HasFactory;

    protected $fillable = ['raw_material_id', 'user_id', 'type', 'quantity', 'stock_before', 'stock_after', 'reason'];

    public function rawMaterial()
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}