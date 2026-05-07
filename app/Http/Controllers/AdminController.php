<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Submission;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // =========================
    // DASHBOARD
    // =========================
    public function dashboard()
    {
        $totalPeserta = User::where('role', 'peserta')->count();

        $accepted = User::where('role', 'peserta')->where('status', 'accepted')->count();
        $pending  = User::where('role', 'peserta')->where('status', 'pending')->count();
        $rejected = User::where('role', 'peserta')->where('status', 'rejected')->count();

        $totalKarya = Submission::count();

        $pendingUsers = User::where('role', 'peserta')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $latestSubmissions = Submission::with('user')
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'totalPeserta',
            'accepted',
            'pending',
            'rejected',
            'totalKarya',
            'pendingUsers',
            'latestSubmissions'
        ));
    }

    // =========================
    // ACCEPT / REJECT
    // =========================
    public function accept($id)
    {
        $user = User::findOrFail($id);

        if ($user->role !== 'peserta') {
            return back()->with('error', 'Hanya peserta yang bisa di ACC!');
        }

        $user->update(['status' => 'accepted']);

        return back()->with('success', 'Peserta berhasil di ACC!');
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);

        if ($user->role !== 'peserta') {
            return back()->with('error', 'Hanya peserta yang bisa ditolak!');
        }

        $user->update(['status' => 'rejected']);

        return back()->with('success', 'Peserta ditolak!');
    }

    // =========================
    // PESERTA
    // =========================

public function peserta(Request $request)
{
    $lomba = Competition::all();

    $query = User::where('role', 'peserta');

    // FILTER LOMBA
    if ($request->competition_id) {
        $query->whereHas('registrations', function ($q) use ($request) {
            $q->where('competition_id', $request->competition_id);
        });
    }

    $peserta = $query->latest()->get();

    // statistik
    $total = $peserta->count();
    $accepted = $peserta->where('status', 'accepted')->count();
    $pending = $peserta->where('status', 'pending')->count();
    $rejected = $peserta->where('status', 'rejected')->count();

    return view('admin.peserta', compact(
        'peserta',
        'lomba',
        'total',
        'accepted',
        'pending',
        'rejected'
    ));
}
    // =========================
    // JURI
    // =========================
    public function juri()
{
    $juri = User::where('role', 'juri')
        ->withCount('scores') // jumlah yang sudah dinilai
        ->get();

    $totalKarya = \App\Models\Submission::count();

    return view('admin.juri', compact('juri', 'totalKarya'));
}

    public function storeJuri(Request $request)
{
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'juri'
    ]);

    return back()->with('success', 'Juri ditambahkan!');
}

public function deleteJuri($id)
{
    User::where('role', 'juri')->findOrFail($id)->delete();

    return back()->with('success', 'Juri dihapus!');
}

    // =========================
    // =========================
// LOMBA (CRUD FULL 🔥)
// =========================

// tampil halaman
public function lomba()
{
    $lomba = Competition::latest()->get();
    return view('admin.lomba', compact('lomba'));
}

// SIMPAN
public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'max_participants' => 'required|numeric',
        'status' => 'required',
        'start_date' => 'required|date',
        'end_date' => 'required|date',
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $path = $request->file('image')->store('competitions', 'public');

    Competition::create([
        'name' => $request->name,
        'description' => $request->description,
        'max_participants' => $request->max_participants,
        'status' => $request->status,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'image' => $path
    ]);

    return back()->with('success', 'Lomba berhasil ditambahkan!');
}

// UPDATE
public function update(Request $request, $id)
{
    $lomba = Competition::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'max_participants' => 'required|numeric',
        'status' => 'required',
        'start_date' => 'required|date',
        'end_date' => 'required|date',
    ]);

    $data = $request->only([
        'name',
        'description',
        'max_participants',
        'status',
        'start_date',
        'end_date'
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('competitions', 'public');
    }

    $lomba->update($data);

    return back()->with('success', 'Lomba berhasil diupdate!');
}

// DELETE
public function deleteLomba($id)
{
    $lomba = Competition::findOrFail($id);
    $lomba->delete();

    return back()->with('success', 'Lomba berhasil dihapus!');
}

    // =========================
    // KARYA (PER LOMBA 🔥)
    // =========================
    public function karya()
{
    $submissions = \App\Models\Submission::with(['user','competition'])
        ->latest()
        ->get();

    $lomba = \App\Models\Competition::all(); // ✅ INI PENTING

    return view('admin.karya', compact('submissions','lomba'));
}

public function karyaByLomba($id)
{
    $submissions = \App\Models\Submission::where('competition_id', $id)
        ->with(['user','competition'])
        ->latest()
        ->get();

    $lomba = \App\Models\Competition::all(); // ✅ WAJIB JUGA

    return view('admin.karya', compact('submissions','lomba'));
}

    public function deleteKarya($id)
    {
        $karya = Submission::findOrFail($id);
        $karya->delete();

        return back()->with('success', 'Karya berhasil dihapus!');
    }

    // =========================
    // PENILAIAN (PER LOMBA 🔥)
    // =========================
    public function penilaian($competition_id)
    {
        $competition = Competition::findOrFail($competition_id);

        $submissions = Submission::with(['user', 'scores.juri'])
            ->where('competition_id', $competition_id)
            ->get();

        $jumlahJuri = User::where('role', 'juri')->count();

        $ranked = $submissions->filter(function ($item) use ($jumlahJuri) {
            return $item->scores->count() == $jumlahJuri;
        })->sortByDesc(function ($item) {
            return $item->scores->avg(function ($score) {
                return ($score->kreativitas + $score->teknik + $score->tema) / 3;
            });
        });

        return view('admin.penilaian', compact(
            'competition',
            'submissions',
            'ranked',
            'jumlahJuri'
        ));
    }

    // =========================
    // RANKING (PER LOMBA 🔥)
    // =========================
    
    public function ranking($competition_id)
{
    $competition = Competition::findOrFail($competition_id);

    $submissions = Submission::with(['user', 'scores'])
        ->where('competition_id', $competition_id)
        ->get();

    $ranking = $submissions->map(function ($item) {

        // 🔥 ambil rata-rata dari semua juri
        $avg = $item->scores->avg('score');

        return [
            'title' => $item->title,
            'user'  => $item->user->name,
            'photo' => $item->photo,
            'nilai' => round($avg ?? 0, 2)
        ];
    })
    ->sortByDesc('nilai')
    ->values();

    return view('admin.ranking', compact('competition', 'ranking'));
}
    public function rankingList()
{
    $lomba = Competition::latest()->get();

    return view('admin.ranking-list', compact('lomba'));
}

    // =========================
    // PUBLISH RANKING 🔥🔥🔥
    // =========================
    public function publish($id)
    {
        $competition = Competition::findOrFail($id);

        $competition->update([
            'is_published' => true,
            'status' => 'finished'
        ]);

        return back()->with('success', 'Ranking berhasil dipublish!');
    }
    public function finish($id)
{
    $lomba = Lomba::findOrFail($id);
    $lomba->status = 'finished';
    $lomba->save();

    return back()->with('success', 'Lomba berhasil di-FINISH');
}
}