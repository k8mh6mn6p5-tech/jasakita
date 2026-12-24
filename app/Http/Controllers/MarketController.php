<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Skill;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MarketController extends Controller
{
    public function home()
    {
        $counts = DB::table('worker_skills as ws')->join('skills as s', 's.id', '=', 'ws.skill_id')
            ->where('s.is_active', true)->whereIn('ws.worker_profile_id', WorkerProfile::listed()->select('id'))
            ->groupBy('s.category_id')->selectRaw('s.category_id, count(distinct ws.worker_profile_id) as total')->pluck('total', 'category_id');

        return view('home', ['counts' => $counts, 'categories' => Category::where('is_active', true)->get(),
            'profiles' => WorkerProfile::cards()->recommended()->limit(3)->get()]);
    }

    public function search(Request $r)
    {
        $r->validate(['q' => 'nullable|string|max:100', 'area' => ['nullable', Rule::in(WorkerProfile::AREAS)],
            'category' => 'nullable|integer', 'skill' => 'nullable|integer', 'min' => 'nullable|integer|min:0', 'max' => 'nullable|integer|min:0',
            'stars' => 'nullable|integer|between:1,5', 'sort' => 'nullable|in:price,new,best']);
        $query = WorkerProfile::cards();
        if ($r->filled('q')) {
            $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $r->q).'%';
            $query->where(fn ($q) => $q->where('bio', 'like', $term)
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term))
                ->orWhereHas('skills', fn ($s) => $s->active()->where(fn ($k) => $k->where('skills.name', 'like', $term)
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $term)))));
        }
        if ($r->filled('area')) {
            $query->where('service_area', $r->area);
        }
        if ($r->filled('category') || $r->filled('skill')) {
            $query->whereHas('skills', fn ($s) => $s->active()
                ->when($r->category, fn ($s, $id) => $s->where('category_id', $id))
                ->when($r->skill, fn ($s, $id) => $s->where('skills.id', $id)));
        }
        if ($r->filled('min')) {
            $query->where('estimated_rate', '>=', $r->min);
        }
        if ($r->filled('max')) {
            $query->where('estimated_rate', '<=', $r->max);
        }
        if ($r->filled('stars')) {
            $query->whereIn('user_id', DB::table('reviews')->select('worker_id')->whereNull('deleted_at')
                ->where('is_visible', true)->groupBy('worker_id')->havingRaw('avg(rating) >= CAST(? AS DECIMAL(4,2))', [(int) $r->stars]));
        }
        match ($r->sort) {
            'price' => $query->orderBy('estimated_rate')->orderBy('id'),
            'new' => $query->latest('id'),
            default => $query->recommended(),
        };

        return view('search', ['profiles' => $query->paginate(12)->withQueryString(),
            'categories' => Category::where('is_active', true)->get(), 'skills' => Skill::active()->orderBy('name')->get()]);
    }

    public function show($id)
    {
        $p = WorkerProfile::cards()->findOrFail($id);

        return view('detail', ['p' => $p, 'reviews' => $p->ratings()->with('customer')->latest()->latest('id')->paginate(8)]);
    }
}
