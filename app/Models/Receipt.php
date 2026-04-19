<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Receipt extends Model
{
    const  InStock = 1;
    const  OutStock = 1;
    const STATUS_PROCESSING = 1;
    const STATUS_DONE = 1;
    use HasFactory;

    protected $table = "receipts";

    protected $fillable = [
        "storage_id", "category_id", "total_price", "quantity","note",
        "delivery_date","type","user_id","image","name","logistics_provider_id",
        "status"
    ];

    public function storage(){
        return $this->hasOne(Storage::class,"id","storage_id");
    }

    public function category(){
        // Co the su dung belongTo() hoac hasOne()
        return $this->hasOne(category::class,"id","category_id");
    }
}
