<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    use HasFactory;
    protected $table = 'services_categories';
    
    protected $fillable = [
        'name',
        'description',
        'icon',
        'color',
        'image',
        'slug',
    ];
    public function services()
    {
        return $this->hasMany(Service::class, 'category_id');
    }
}
