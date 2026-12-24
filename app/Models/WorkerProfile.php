<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkerProfile extends Model
{
    const AREAS = ['Coblong', 'Sukajadi', 'Cicendo', 'Bandung Wetan', 'Lengkong', 'Cidadap', 'Antapani', 'Buahbatu', 'Andir', 'Regol'];

    const UNITS = ['jam', 'hari', 'pekerjaan'];

    protected $guarded = ['id'];

    protected $casts = ['portfolio' => 'array', 'available' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'worker_skills');
    }

    public function ratings()
    {
        return $this->hasMany(Review::class, 'worker_id', 'user_id')->where('is_visible', true);
    }

    public function scopeListed($q)
    {
        return $q->whereHas('user', fn ($u) => $u->where('role', 'worker')->where('is_active', true)->where('name', '!=', ''))
            ->where('bio', '!=', '')->where('estimated_rate', '>', 0)->whereIn('service_area', self::AREAS)
            ->whereHas('skills', fn ($s) => $s->active());
    }

    public function scopeCards($q)
    {
        return $q->listed()->with(['user', 'skills' => fn ($s) => $s->active()->orderBy('skills.id')])->withCount('ratings')->withAvg('ratings', 'rating');
    }

    public function scopeRecommended($q)
    {
        return $q->orderByDesc('available')->orderByDesc('ratings_avg_rating')->orderByDesc('ratings_count')->orderBy('id');
    }
}
