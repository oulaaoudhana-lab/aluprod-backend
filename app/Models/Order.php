<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['reference', 'customer_name', 'customer_email', 'customer_phone', 'quantity_kg', 'unit_price', 'total_price', 'status', 'delivery_date', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productionTasks()
    {
        return $this->hasMany(ProductionTask::class);
    }
}