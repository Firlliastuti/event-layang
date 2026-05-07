<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\Competition;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    // =========================
    // HALAMAN UPLOAD
    // =========================
    public function create($id)
    {
        $competition = Competition::withCount('participants')->findOrFail($id);

        // cek kuota
        $isFull = $competition->participants_count >= $competition->max_participants;

        return view('submissions.create', compact('competition', 'isFull'));
    }

    // =========================
    // SIMPAN KARYA
    // =========================
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'competition_id' => 'required|exists:competitions,id',
            'title' => 'required',
            'photo' => 'required|image',
            'description' => 'required'
        ]);

        // ambil lomba + hitung peserta
        $competition = Competition::withCount('participants')
            ->findOrFail($request->competition_id);

        // 🚫 cek kuota penuh
        if ($competition->participants_count >= $competition->max_participants) {
            return back()->with('error', 'Kuota sudah penuh!');
        }

        // 🚫 cek sudah upload
        $sudahUpload = Submission::where('user_id', $user->id)
            ->where('competition_id', $request->competition_id)
            ->exists();

        if ($sudahUpload) {
            return redirect('/lomba')->with('error', 'Kamu sudah upload karya!');
        }

        // 🔥 MASUKKAN KE PESERTA (FIX UTAMA)
        Registration::firstOrCreate([
            'user_id' => $user->id,
            'competition_id' => $request->competition_id
        ]);

        // simpan file
        $path = $request->file('photo')->store('submissions', 'public');

        // simpan karya
        Submission::create([
            'user_id' => $user->id,
            'competition_id' => $request->competition_id,
            'title' => $request->title,
            'photo' => $path,
            'description' => $request->description
        ]);

        return redirect('/upload-success')
            ->with('success', 'Karya berhasil diupload! 🚀');
    }
}