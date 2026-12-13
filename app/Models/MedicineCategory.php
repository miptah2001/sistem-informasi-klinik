<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class MedicineCategory extends Model
{
    use Hasfactory;

    protected $fillable = ['nama','deskripsi'];

    public function medicines()
    {
        return $this->hasMany(Medicine::class, 'category_id');
    }
}
