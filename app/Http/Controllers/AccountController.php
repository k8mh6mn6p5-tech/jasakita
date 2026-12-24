<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Review;
use App\Models\Skill;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    private const IMAGE = 'image|mimes:jpg,jpeg,png|max:2048';

    public function register(Request $r)
    {
        if (is_string($r->email)) {
            $r->merge(['email' => strtolower($r->email)]);
        }
        $data = $r->validate(['name' => 'required|string|min:2|max:80', 'email' => 'required|email|max:200|unique:users',
            'phone' => 'required|string|digits_between:10,15|unique:users', 'role' => 'required|in:worker,customer', 'password' => 'required|string|min:8|confirmed']);
        Auth::login(User::create($data)->refresh());
        $r->session()->regenerate();
        if ($data['role'] === 'worker') {
            $r->session()->forget('url.intended');
        }

        return redirect()->intended('/dashboard')->with('ok', 'Akun berhasil dibuat.');
    }

    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        $data['email'] = strtolower($data['email']);
        if (! Auth::attempt($data + ['is_active' => true])) {
            return back()->withInput($r->only('email'))->withErrors('Email atau kata sandi salah, atau akun nonaktif.');
        }
        $r->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/');
    }

    public function dashboard(Request $r)
    {
        $u = $r->user();
        $orders = Booking::forUser($u);
        $stats = $u->role === 'admin' ? ['Pengguna' => User::count(), 'Pekerja aktif' => User::whereRole('worker')->whereIsActive(true)->count(),
            'Pesanan' => Booking::count(), 'Ulasan' => Review::count()] :
            ['Menunggu tanggapan' => (clone $orders)->whereStatus('PENDING')->count(), 'Diterima' => (clone $orders)->whereStatus('ACCEPTED')->count(),
                'Selesai' => (clone $orders)->whereStatus('COMPLETED')->count()];
        $profile = WorkerProfile::cards()->where('user_id', $u->id)->first();

        return view('dashboard', ['stats' => $stats, 'profile' => $profile, 'orders' => $orders->with('customer', 'worker')->latest('id')->take(5)->get()]);
    }

    public function password(Request $r)
    {
        $r->validate(['current_password' => 'required|current_password', 'password' => 'required|string|min:8|confirmed']);
        $r->user()->update(['password' => $r->password]);
        $r->session()->regenerate();

        return back()->with('ok', 'Kata sandi sudah diganti.');
    }

    public function update(Request $r)
    {
        $u = $r->user();
        $r->validate(['name' => 'required|string|min:2|max:80', 'phone' => ['required', 'string', 'digits_between:10,15', Rule::unique('users')->ignore($u)], 'photo' => 'nullable|'.self::IMAGE]);
        $u->fill($r->only('name', 'phone'));
        $this->upload($r);
        $u->save();

        return back()->with('ok', 'Akun diperbarui.');
    }

    private function upload($r)
    {
        if ($r->hasFile('photo')) {
            $r->user()->photo = basename($r->file('photo')->store('photos', 'local'));
        }
    }

    public function photo($file)
    {
        abort_unless(Storage::disk('local')->exists("photos/$file"), 404);

        return Storage::disk('local')->response("photos/$file", null, ['X-Content-Type-Options' => 'nosniff']);
    }

    public function profile(Request $r)
    {
        return view('profile', ['p' => $r->user()->profile ?? new WorkerProfile,
            'categories' => Category::whereIsActive(true)->with(['skills' => fn ($s) => $s->active()])->get()]);
    }

    public function save(Request $r)
    {
        $data = $r->validate(['bio' => 'required|string|max:1000', 'experience' => 'nullable|string|max:3000',
            'service_area' => ['required', Rule::in(WorkerProfile::AREAS)], 'estimated_rate' => 'required|integer|min:1|max:999999999',
            'rate_unit' => ['required', Rule::in(WorkerProfile::UNITS)], 'available' => 'required|boolean', 'skills' => 'required|array|min:1',
            'skills.*' => 'integer|distinct', 'photo' => 'nullable|'.self::IMAGE, 'portfolio' => 'nullable|array|max:3', 'portfolio.*' => self::IMAGE]);
        if (Skill::active()->whereIn('id', $data['skills'])->count() !== count($data['skills'])) {
            return back()->withErrors('Pilih keahlian aktif.')->withInput();
        }
        DB::transaction(function () use ($data, $r) {
            $p = $r->user()->profile()->first() ?? new WorkerProfile;
            $p->fill(collect($data)->except(['skills', 'photo', 'portfolio'])->all());
            if ($r->hasFile('portfolio')) {
                $p->portfolio = array_map(fn ($f) => basename($f->store('photos', 'local')), $r->file('portfolio'));
            } elseif ($r->boolean('clear')) {
                $p->portfolio = [];
            }
            $this->upload($r);
            $r->user()->save();
            $r->user()->profile()->save($p);
            $p->skills()->sync($data['skills']);
        });

        return redirect('/dashboard')->with('ok', 'Profil jasa tersimpan.');
    }

    public function remove(Request $r)
    {
        if (Booking::forUser($r->user())->whereIn('status', ['PENDING', 'ACCEPTED'])->exists()) {
            return back()->withErrors('Selesaikan permintaan dan pekerjaan aktif dahulu.');
        }
        $r->user()->profile()->delete();

        return redirect('/dashboard')->with('ok','Profil jasa dihapus. Riwayat pesanan tetap tersimpan.');
    }
}
