<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Donasi;
use App\Models\KategoriDonasi;
use App\Models\Donatur;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DonasiController extends Controller
{
    public function index(){
        $daftarDonasi = Donasi::with(['donatur', 'kategori'])
                ->latest()
                ->get();
        return view('index', compact('daftarDonasi'));
    }

    public function create(){
        $categories = KategoriDonasi::all();
        return view('form_donasi', compact('categories'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nama_donatur' => 'required|string|max:200',
            'email' => 'required|email|max:200',
            'no_hp' => 'required|numeric',
            'kategori_id' => 'required|exists:kategori_donasi,id',
            'nominal' => 'required|numeric|min:1',
            'pesan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated){

        $donatur = Donatur::updateOrCreate(
            ['email' => $validated['email']],
            [
                'nama_donatur' => $validated['nama_donatur'],
                'no_hp' => $validated['no_hp'],
            ]   
        );
        
        Donasi::create([
            'donatur_id' => $donatur->id,
            'kategori_id' => $validated['kategori_id'],
            'nominal' => $validated['nominal'],
            'pesan' => $validated['pesan'],
            'tanggal_donasi' => now(),
        ]);
        });
        return redirect()->route('home')->with('success', 'Terima kasih, donasi anda telah berhasil dikrim');
    }
    
    public function daftarDonasi(){
        $donations = Donasi::with(['donatur', 'kategori'])->latest()->get();    
        return view('daftar_donasi', compact('donations'));
    }
}
