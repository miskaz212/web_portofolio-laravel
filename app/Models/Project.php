<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title','slug','description','cover_image','tech_stack','project_url','featured'
    ];

    // helper untuk tech stack menjadi array
    public function getTechArrayAttribute()
    {
        return $this->tech_stack ? explode(',', $this->tech_stack) : [];
    }
}
