<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['status' => 'nullable|in:'.implode(',', array_keys(Booking::LABELS)), 'date' => 'nullable|date_format:Y-m-d']);
        $query = Booking::forUser($r->user())->with('customer', 'worker');
        if ($r->status) {
            $query->where('status', $r->status);
        }
        if ($r->date) {
            $query->whereDate('scheduled_at', $r->date);
        }

        return view('orders', ['orders' => $query->latest('id')->paginate(12)->withQueryString()]);
    }

    public function create($id)
    {
        $p = WorkerProfile::cards()->findOrFail($id);
        if (! $p->available) {
            return redirect("/pekerja/$id")->withErrors('Pekerja belum tersedia.');
        }

        return view('book', compact('p'));
    }

    public function store(Request $r, $id)
    {
        $data = $r->validate(['skill_id' => 'required|integer', 'scheduled_at' => 'required|date_format:Y-m-d\TH:i|after:now',
            'description' => 'required|string|min:20|max:1000', 'address' => 'required|string|max:500']);
        $b = DB::transaction(function () use ($r, $id, $data) {
            $p = WorkerProfile::listed()->lockForUpdate()->findOrFail($id);
            abort_if($p->user_id === $r->user()->id, 403);
            $skill = $p->skills()->active()->find($data['skill_id']);
            if (! $p->available || ! $skill) {
                throw ValidationException::withMessages(['skill_id' => 'Pekerja atau keahlian ini tidak tersedia.']);
            }
            $b = Booking::create($data + ['customer_id' => $r->user()->id, 'worker_id' => $p->user_id,
                'estimated_amount' => $p->estimated_rate, 'rate_unit' => $p->rate_unit, 'service_area' => $p->service_area,
                'skill_name' => $skill->name, 'status' => 'PENDING']);
            $b->recordEvent($r->user()->id);

            return $b;
        });

        return redirect("/pesanan/$b->id")->with('ok', 'Permintaan terkirim. Pantau tanggapan pekerja di sini.');
    }

    public function show(Request $r, $id)
    {
        $b = Booking::forUser($r->user())->findOrFail($id);

        return view('order', ['b' => $b, 'events' => DB::table('booking_events')->where('booking_id', $id)->orderBy('id')->get()]);
    }

    public function change(Request $r, $id)
    {
        $u = $r->user();
        $status = $r->input('status');
        $r->validate(['status' => 'required|in:ACCEPTED,REJECTED,CANCELLED,COMPLETED', 'reason' => ($status === 'CANCELLED' && $u->role === 'worker' ? 'required' : 'nullable').'|string|max:500']);
        DB::transaction(function () use ($id, $u, $r, $status) {
            // Serialize decisions for the same worker before checking for scheduling conflicts.
            if ($u->role === 'worker') {
                User::lockForUpdate()->findOrFail($u->id);
            }
            $b = Booking::forUser($u)->lockForUpdate()->findOrFail($id);
            $allowed = match ($b->status) {
                'PENDING' => $u->role === 'worker' ? ['ACCEPTED', 'REJECTED'] : ['CANCELLED'],
                'ACCEPTED' => $u->role === 'worker' ? ['COMPLETED', 'CANCELLED'] : ['CANCELLED'],
                default => [],
            };
            if (! in_array($status, $allowed, true)) {
                throw ValidationException::withMessages(['status' => 'Perubahan status tidak diizinkan. Periksa kembali pesanan.']);
            }
            if ($status === 'ACCEPTED' && Booking::whereWorkerId($u->id)->whereStatus('ACCEPTED')->where('scheduled_at', $b->scheduled_at)->exists()) {
                throw ValidationException::withMessages(['status' => 'Jadwal bentrok dengan pekerjaan yang sudah diterima.']);
            }
            $b->update(['status' => $status, 'completed_at' => $status === 'COMPLETED' ? now() : null,
                'reason' => in_array($status, ['CANCELLED', 'REJECTED']) ? $r->reason : null]);
            $b->recordEvent($u->id);
        }, 3);

        return redirect("/pesanan/$id")->with('ok', 'Status pesanan diperbarui.');
    }

    private function reviewable($b)
    {
        if ($b->status !== 'COMPLETED') {
            throw ValidationException::withMessages(['rating' => 'Ulasan hanya dapat diberikan setelah pekerjaan selesai.']);
        }
        if ($b->review?->trashed() || ($b->review && ! $b->review->is_visible)) {
            throw ValidationException::withMessages(['rating' => 'Ulasan ini telah dihapus atau dimoderasi.']);
        }
    }

    public function form(Request $r, $id)
    {
        $b = Booking::forUser($r->user())->findOrFail($id);
        try {
            $this->reviewable($b);
        } catch (ValidationException $e) {
            return redirect("/pesanan/$id")->withErrors($e->errors());
        }

        return view('rate', compact('b'));
    }

    public function review(Request $r, $id)
    {
        DB::transaction(function () use ($r, $id) {
            $b = Booking::forUser($r->user())->lockForUpdate()->findOrFail($id);
            $this->reviewable($b);
            $data = $r->validate(['rating' => 'required|integer|between:1,5', 'comment' => 'required|string|min:10|max:500']);
            $data['rating'] = (string) (int) $data['rating'];
            if ($r->isMethod('put')) {
                abort_unless($b->review, 404);
                $b->review->update($data);
            } else {
                if ($b->review) {
                    throw ValidationException::withMessages(['rating' => 'Pesanan ini sudah diulas.']);
                }
                $b->review()->create($data + ['customer_id' => $b->customer_id, 'worker_id' => $b->worker_id]);
            }
        });

        return redirect("/pesanan/$id")->with('ok', 'Terima kasih. Ulasan Anda tersimpan.');
    }

    public function remove(Request $r, $id)
    {
        DB::transaction(function () use ($r, $id) {
            $b = Booking::forUser($r->user())->lockForUpdate()->findOrFail($id);
            $this->reviewable($b);
            $b->review()->firstOrFail()->delete();
        });

        return redirect("/pesanan/$id")->with('ok','Ulasan dihapus.');
    }
}
