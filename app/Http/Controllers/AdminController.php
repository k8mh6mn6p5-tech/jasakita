<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Review;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function users(Request $r)
    {
        $r->validate(['q' => 'nullable|string|max:100', 'role' => 'nullable|in:admin,worker,customer', 'active' => 'nullable|boolean']);
        $query = User::query();
        if ($r->filled('q')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%$r->q%")->orWhere('email', 'like', "%$r->q%"));
        }
        if ($r->role) {
            $query->where('role', $r->role);
        }
        if ($r->filled('active')) {
            $query->where('is_active', $r->active);
        }

        return view('users', ['users' => $query->orderBy('name')->paginate(15)->withQueryString()]);
    }

    public function toggle(Request $r, User $user)
    {
        if ($r->user()->is($user)) {
            return back()->withErrors('Anda tidak bisa menonaktifkan akun sendiri.');
        }
        $user->is_active = ! $user->is_active;
        $user->save();

        return back()->with('ok', 'Status akun diperbarui.');
    }

    public function catalog()
    {
        return view('catalog', ['categories' => Category::with('skills')->get()]);
    }

    public function save(Request $r, $kind, $id = null)
    {
        $category = $kind === 'kategori';
        $model = $category ? new Category : new Skill;
        if ($id) {
            $model = $model->findOrFail($id);
        }
        if ($r->input('action') === 'delete' && $model->exists) {
            $used = $category ? $model->skills()->exists() : DB::table('worker_skills')->where('skill_id', $id)->exists() || DB::table('bookings')->where('skill_id', $id)->exists();
            if ($used) {
                return back()->withErrors('Data masih digunakan. Nonaktifkan agar riwayat tetap utuh.');
            }
            $model->delete();

            return back()->with('ok', 'Data dihapus.');
        }
        $unique = Rule::unique($model->getTable(), 'name')->ignore($model);
        $rules = ['name' => ['required', 'string', 'max:80', $unique], 'is_active' => 'required|boolean'];
        if ($category) {
            $r->merge(['slug' => Str::slug(is_string($r->name) ? $r->name : '')]);
            $rules += ['description' => 'required|string|max:240', 'slug' => ['required', 'max:100', Rule::unique('categories')->ignore($model)]];
        } else {
            $rules['category_id'] = 'required|integer|exists:categories,id';
            $unique->where('category_id', $r->input('category_id'));
        }
        $model->fill($r->validate($rules))->save();

        return back()->with('ok', 'Data disimpan.');
    }

    public function reviews(Request $r)
    {
        $query = Review::with('customer', 'worker')->latest('id');
        if ($r->user()->role === 'worker') {
            $query->whereWorkerId($r->user()->id)->whereIsVisible(true);
        }

        return view('reviews', ['reviews' => $query->paginate(12)]);
    }

    public function moderate(Request $r, Review $review)
    {
        $data = $r->validate(['moderation_note' => 'required|string|max:250', 'is_visible' => 'required|boolean']);
        DB::transaction(fn () => $review->update($data));

        return back()->with('ok','Moderasi ulasan disimpan.');
    }
}
