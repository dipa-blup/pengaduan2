<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AspirationController extends Controller
{
    public function index()
    {
        $aspirations = Aspiration::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.aspirations.index', compact('aspirations'));
    }

    public function show(Aspiration $aspiration)
    {
        $feedback = $aspiration->feedback;
        return view('admin.aspirations.show', compact('aspiration', 'feedback'));
    }

    public function storeFeedback(Request $request, Aspiration $aspiration)
    {
        $request->validate([
            'isi_feedback' => 'required|string|min:10'
        ]);

        Feedback::create([
            'aspiration_id' => $aspiration->id,
            'admin_id' => Auth::id(),
            'isi_feedback' => $request->isi_feedback,
            'tanggal_feedback' => now()
        ]);

        return redirect()->back()->with('success', 'Feedback berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, Aspiration $aspiration)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai'
        ]);

        $aspiration->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status aspirasi berhasil diperbarui.');
    }
}