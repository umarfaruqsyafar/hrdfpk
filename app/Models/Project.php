<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // Boot method untuk otomatis set slug & meta_description
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            // generate slug unik
            $slug = Str::slug($project->name);
            $count = Project::where('slug', 'LIKE', "{$slug}%")->count();
            $project->slug = $count ? "{$slug}-{$count}" : $slug;
        });

        static::updating(function ($project) {
            // update slug jika category berubah
            if ($project->isDirty('project')) {
                $slug = Str::slug($project->name);
                $count = Project::where('slug', 'LIKE', "{$slug}%")->where('id', '!=', $project->id)->count();
                $project->slug = $count ? "{$slug}-{$count}" : $slug;
            }
        });
    }

    public function files()
    {
        return $this->hasMany(ProjectFile::class);
    }
}
