<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasis = auth()->user()->notifikasis()->orderByDesc('created_at')->paginate(20);
        return view('notifikasi.index', compact('notifikasis'));
    }

    public function baca(Notifikasi $notifikasi)
    {
        abort_unless($notifikasi->id_user === auth()->id(), 403);
        
        // Tandai notifikasi ini sebagai dibaca
        $notifikasi->update(['is_read' => true]);

        // Jika notifikasi ini terkait dengan entitas tertentu,
        // tandai semua notifikasi untuk entitas yang sama sebagai telah dibaca
        if ($notifikasi->related_id && $notifikasi->related_type) {
            auth()->user()->notifikasis()
                ->where('related_id', $notifikasi->related_id)
                ->where('related_type', $notifikasi->related_type)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        if ($notifikasi->link) {
            return redirect($notifikasi->link);
        }

        return back()->with('success', 'Notifikasi ditandai telah dibaca.');
    }

    public function bacaSemua()
    {
        auth()->user()->notifikasis()->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }
}
