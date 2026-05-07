<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Submission;

class CompetitionController extends Controller
{
    // =========================
    // LIST LOMBA (USER)
    // =========================
   public function index(Request $request)
{
    $query = Competition::query();

    if ($request->status) {
        $query->where('status', $request->status);
    }

    $userId = auth()->id();

    $lomba = $query->withCount('participants')
        ->with(['participants' => function($q) use ($userId) {
            $q->where('user_id', $userId);
        }])
        ->latest()
        ->get()
        ->map(function ($item) {
            // 🔥 ini yang bikin JOINED muncul
            $item->is_joined = $item->participants->count() > 0;
            return $item;
        });

    return view('user.lomba', compact('lomba'));
}
    // =========================
    // ADMIN VIEW
    // =========================
    public function admin()
    {
        // 🔥 biar admin lihat jumlah peserta
        $lomba = Competition::withCount('participants')
            ->latest()
            ->get();

        return view('admin.lomba', compact('lomba'));
    }

    // =========================
    // CREATE LOMBA
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'max_participants' => 'required|integer',
            'start_date' => 'required',
            'end_date' => 'required',
            'status' => 'required',
            'description' => 'required',
            'image' => 'required|image'
        ]);

        $imagePath = $request->file('image')->store('lomba', 'public');

        Competition::create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'max_participants' => $request->max_participants,
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_published' => 0 // default belum publish
        ]);

        return back()->with('success', 'Lomba berhasil ditambahkan!');
    }

    // =========================
    // UPDATE LOMBA
    // =========================
    public function update(Request $request, $id)
    {
        $lomba = Competition::findOrFail($id);

        $path = $lomba->image;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('lomba', 'public');
        }

        $lomba->update([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $path,
            'max_participants' => $request->max_participants,
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return back()->with('success', 'Lomba berhasil diupdate!');
    }

    // =========================
    // DELETE LOMBA
    // =========================
    public function delete($id)
    {
        $lomba = Competition::findOrFail($id);
        $lomba->delete();

        return back()->with('success', 'Lomba dihapus!');
    }

    // =========================
    // RANKING USER (LIST)
    // =========================
    public function rankingUser()
    {
        $competitions = Competition::latest()->get();

        foreach ($competitions as $comp) {

            // ambil top score (sementara pakai score langsung)
            $top = Submission::where('competition_id', $comp->id)
                ->with('user')
                ->orderByDesc('score')
                ->first();

            $comp->topUser = $top?->user;
            $comp->topScore = $top?->score;
        }

        return view('user.ranking', compact('competitions'));
    }

    // =========================
    // DETAIL RANKING (USER)
    // =========================
    public function rankingDetail($id)
    {
        $competition = Competition::findOrFail($id);

        // 🚫 kalau belum publish
        if (!$competition->is_published) {
            return back()->with('error', 'Ranking belum dipublish');
        }

        // 🔥 pakai AVG dari juri (PRO SYSTEM)
        $submissions = Submission::with('user', 'scores')
            ->where('competition_id', $id)
            ->get()
            ->map(function ($item) {
                $item->avg_score = $item->scores->avg('score');
                return $item;
            })
            ->sortByDesc('avg_score')
            ->values();

        return view('user.ranking-detail', compact('competition', 'submissions'));
    }

    // =========================
    // FINISH LOMBA (ADMIN)
    // =========================
    public function finish($id)
    {
        $competition = Competition::findOrFail($id);

        // 🔥 set selesai + publish ranking
        $competition->status = 'finished';
        $competition->is_published = 1;
        $competition->save();

        return back()->with('success', 'Lomba selesai & ranking dipublish 🚀');
    }
}