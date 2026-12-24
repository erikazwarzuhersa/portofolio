<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Faq;
use App\Models\Karya;
use App\Models\Layanan;
use App\Models\Testimoni;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        $layanan = Layanan::orderBy('urutan')->orderBy('nama')->get();
        $karya = Karya::with('layanan')->latest()->get();
        $testimoni = Testimoni::where('izin_tampil', true)->latest()->get();
        $faq = Faq::orderBy('id')->get();

        return view('portfolio.home', compact('layanan', 'karya', 'testimoni', 'faq'));
    }

    public function karya(string $slug): View
    {
        $karya = Karya::with('layanan')->where('slug', $slug)->firstOrFail();

        return view('portfolio.karya', compact('karya'));
    }

    public function blog(): View
    {
        $artikel = Artikel::whereDate('tanggal', '<=', today())->orderByDesc('tanggal')->paginate(9);

        return view('portfolio.blog', compact('artikel'));
    }

    public function artikel(string $slug): View
    {
        $artikel = Artikel::where('slug', $slug)->whereDate('tanggal', '<=', today())->firstOrFail();

        return view('portfolio.artikel', compact('artikel'));
    }
}
