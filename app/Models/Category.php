<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    // protected $fillable = [
    //     'title', 
    //     'slug', 
    //     'parent_id', 
    //     'position', 
    //     'ordering', 
    //     'is_featured', 
    //     'meta_title', 
    //     'meta_keywords', 
    //     'meta_description', 
    //     'meta_image', 
    //     'status', 
    //     'image', 
    //     'type', 
    //     'image_media_id', 
    //     'total_courses'
    // ];

    protected $casts = [
        'courses_count'=>'int',
        'course_list_count'=>'int',
        'status'=>'int',
        'created_at'=>'date',
        'updated_at'=>'date',
    ];

    public function sub_categories(){
        return $this->hasMany(Category::class,'parent_id', 'id');
    }

    public function category(){
        return $this->belongsTo(Category::class,'parent_id', 'id');
    }

    public function course_list(){
        return $this->hasMany(Course::class,'sub_category_id','id');
        // return $this->hasManyThrough(Course::class, Category::class, 'parent_id', 'category_id');
    }

    public function courses(){
        return $this->hasMany(Course::class);
    }
}
