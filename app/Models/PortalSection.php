<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortalSection extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'order'];

    public function settings()
    {
        return $this->hasMany(PortalSetting::class, 'portal_section_id')->orderBy('id');
    }
}
