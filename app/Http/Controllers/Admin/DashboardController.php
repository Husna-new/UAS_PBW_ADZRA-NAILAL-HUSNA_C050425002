<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Partner;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $isAdmin = auth()->user()->isAdmin();

        $stats = $isAdmin
            ? [
                ['label' => 'Mitra Industri Aktif', 'value' => Partner::query()->where('is_active', true)->count(), 'hint' => 'Mitra yang terhubung dengan portal'],
                ['label' => 'Lowongan Magang Buka', 'value' => Internship::query()->where('status', '!=', 'Ditutup')->count(), 'hint' => 'Posisi yang masih menerima pendaftaran'],
                ['label' => 'Berita Terbit', 'value' => Post::query()->where('type', 'berita')->where('is_published', true)->count(), 'hint' => 'Publikasi kampus terbaru'],
                ['label' => 'Akun Pengguna', 'value' => User::query()->count(), 'hint' => 'Admin dan editor portal'],
            ]
            : [
                ['label' => 'Berita Terbit', 'value' => Post::query()->where('type', 'berita')->where('is_published', true)->count(), 'hint' => 'Publikasi kampus terbaru'],
                ['label' => 'Pengumuman', 'value' => Post::query()->where('type', 'pengumuman')->where('is_published', true)->count(), 'hint' => 'Pengumuman aktif untuk mahasiswa'],
            ];

        $recentPosts = Post::query()
            ->orderByDesc('published_at')
            ->take(5)
            ->get(['id', 'title', 'type', 'published_at']);

        $recentInternships = $isAdmin
            ? Internship::query()
                ->with('partner')
                ->orderByDesc('deadline')
                ->take(5)
                ->get(['id', 'partner_id', 'title', 'deadline', 'status'])
            : collect();

        return view('admin.dashboard', compact('isAdmin', 'stats', 'recentPosts', 'recentInternships'));
    }
}
