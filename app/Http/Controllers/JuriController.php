<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Submission;
use App\Models\Score;
use Illuminate\Support\Facades\Auth;

class JuriController extends Controller
{
    // =========================
    // DASHBOARD
    // =========================
    public function dashboard()
    {
        $juriId = auth()->id();

        $totalPeserta = \App\Models\User::where('role','peserta')
            ->where('status','accepted')
            ->count();

        $totalKarya = Submission::count();
        $totalLomba = Competition::count();

        // ✅ sudah dinilai oleh juri ini
        $sudahDinilai = Score::where('juri_id', $juriId)->count();

        // ✅ belum dinilai oleh juri ini
        $belumDinilai = Submission::whereDoesntHave('scores', function($q) use ($juriId) {
            $q->where('juri_id', $juriId);
        })->count();

        $lomba = Competition::withCount(['participants','submissions'])
            ->latest()
            ->get();

        return view('juri.dashboard', compact(
            'totalPeserta',
            'totalKarya',
            'totalLomba',
            'sudahDinilai',
            'belumDinilai',
            'lomba'
        ));
    }

    // =========================
    // LIST KARYA
    // =========================
    public function karya($id)
    {
        $competition = Competition::findOrFail($id);

        // 🔥 WAJIB include scores
        $submissions = Submission::with(['user','scores'])
            ->where('competition_id', $id)
            ->latest()
            ->get();

        return view('juri.karya', compact('competition','submissions'));
    }

    // =========================
    // HALAMAN NILAI
    // =========================
    public function nilai($id)
    {
        $submission = Submission::with(['competition','scores'])->findOrFail($id);

        $juriId = auth()->id();

        // ✅ nilai juri ini (kalau sudah pernah nilai)
        $myScore = $submission->scores
            ->where('juri_id', $juriId)
            ->first();

        // 🔥 cari next yg BELUM dinilai juri ini
        $next = Submission::where('competition_id', $submission->competition_id)
            ->whereDoesntHave('scores', function($q) use ($juriId) {
                $q->where('juri_id', $juriId);
            })
            ->orderBy('id')
            ->first();

        return view('juri.nilai', compact('submission','next','myScore'));
    }

    // =========================
    // SIMPAN NILAI (FIX TOTAL)
    // =========================
    public function store(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|numeric|min:0|max:100'
        ]);

        $juriId = auth()->id();

        // ✅ simpan ke tabel scores (bukan submissions!)
        Score::updateOrCreate(
            [
                'submission_id' => $id,
                'juri_id' => $juriId
            ],
            [
                'score' => $request->score
            ]
        );

        $submission = Submission::findOrFail($id);

        // 🔥 cari next yang BELUM dinilai oleh juri ini
        $next = Submission::where('competition_id', $submission->competition_id)
            ->whereDoesntHave('scores', function($q) use ($juriId) {
                $q->where('juri_id', $juriId);
            })
            ->orderBy('id')
            ->first();

        if ($next) {
            return redirect('/juri/nilai/' . $next->id)
                ->with('success', 'Nilai tersimpan, lanjut 🔥');
        }

        return redirect('/juri/selesai/' . $submission->competition_id)
            ->with('success', 'Semua karya sudah dinilai! 🎉');
    }

    // =========================
    // SELESAI
    // =========================
    public function selesai($id)
{
    $competition = Competition::findOrFail($id);

    $submissions = Submission::with('scores')
        ->where('competition_id', $id)
        ->get();

    $total = $submissions->count();

    // 🔥 hitung rata-rata dari semua score juri
    $allScores = $submissions->flatMap(function ($item) {
        return $item->scores->pluck('score');
    });

    $avg = $allScores->avg() ?? 0;

    return view('juri.selesai', compact('competition','total','avg'));
}

    // =========================
    // RANKING LIST
    // =========================
    public function ranking()
    {
        $competitions = Competition::where('is_published', 1)
            ->latest()
            ->get();

        return view('juri.ranking', compact('competitions'));
    }

    // =========================
    // RANKING DETAIL (AVG SCORE)
    // =========================
    public function rankingDetail($id)
{
    $competition = Competition::findOrFail($id);

    $submissions = Submission::with(['user','scores'])
        ->where('competition_id', $id)
        ->get()
        ->map(function($item) {
            $item->avg_score = $item->scores->avg('score');
            return $item;
        })
        ->sortByDesc('avg_score')
        ->values();

    return view('juri.ranking-detail', compact('competition','submissions'));
}
}