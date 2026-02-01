<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AspirationController extends Controller
{
    public function index()
    {
        $aspirations = Aspiration::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('student.aspirations.index', compact('aspirations'));
    }

    public function create()
    {
        return view('student.aspirations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string|min:20',
            'kategori' => 'required|in:akademik,fasilitas,ekstrakurikuler,lainnya',
            'anonim' => 'boolean'
        ]);

        Aspiration::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'isi' => $request->isi,
            'kategori' => $request->kategori,
            'anonim' => $request->has('anonim')
        ]);

        return redirect()->route('student.aspirations.index')
            ->with('success', 'Aspirasi berhasil dikirim!');
    }

    public function show(Aspiration $aspiration)
    {
        // Pastikan hanya pemilik yang bisa melihat
        if ($aspiration->user_id !== Auth::id()) {
            abort(403);
        }
        
        $feedback = $aspiration->feedback;
        return view('student.aspirations.show', compact('aspiration', 'feedback'));
    }
}