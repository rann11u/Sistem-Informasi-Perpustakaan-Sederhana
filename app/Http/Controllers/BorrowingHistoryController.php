<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Book;

class BorrowingHistoryController extends Controller
{
    /**
     * Helper untuk mengambil member yang sedang aktif
     */
    protected function getActiveMember()
    {
        if (Auth::guard('member')->check()) {
            return Auth::guard('member')->user();
        }
        $webUser = Auth::guard('web')->user();
        if ($webUser) {
            return $webUser->member ?? Member::where('email', $webUser->email)->first();
        }
        return null;
    }

    /**
     * Menampilkan halaman riwayat peminjaman milik member yang sedang login.
     */
    public function index(Request $request)
    {
        $member = $this->getActiveMember();
        $user   = $member;

        $borrowings = collect(); // default kosong

        if ($member) {
            $query = Borrowing::with(['details.book.category', 'user'])
                ->where('member_id', $member->id);

            // Filter status jika ada
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $borrowings = $query->latest()->get();
        }

        // Hitung per-status untuk badge tab
        $countBooked   = $member ? Borrowing::where('member_id', $member->id)->where('status', 'booked')->count()   : 0;
        $countBorrowed = $member ? Borrowing::where('member_id', $member->id)->where('status', 'borrowed')->count() : 0;
        $countReturned = $member ? Borrowing::where('member_id', $member->id)->where('status', 'returned')->count() : 0;

        return view('member.history', compact('user', 'member', 'borrowings', 'countBooked', 'countBorrowed', 'countReturned'));
    }

    /**
     * Menampilkan halaman cetak (PDF-print) untuk satu transaksi.
     * URL: /riwayat/{id}/invoice
     */
    public function invoice($id)
    {
        $member = $this->getActiveMember();
        $user   = $member;

        // Pastikan transaksi milik member yang login
        $borrowing = Borrowing::with(['details.book.category', 'member', 'user'])
            ->where('id', $id)
            ->where('member_id', optional($member)->id)
            ->firstOrFail();

        return view('member.invoice', compact('borrowing', 'member', 'user'));
    }

    /**
     * Memperpanjang masa peminjaman (+3 hari) oleh member.
     * Syarat: status borrowed, belum pernah diperpanjang, dan belum melewati jatuh tempo.
     */
    public function extend($id)
    {
        $member = $this->getActiveMember();

        if (! $member) {
            return back()->with('error', 'Data anggota tidak valid.');
        }

        $borrowing = Borrowing::where('id', $id)
            ->where('member_id', $member->id)
            ->firstOrFail();

        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'Hanya peminjaman aktif yang dapat diperpanjang.');
        }

        if ($borrowing->is_extended) {
            return back()->with('error', 'Peminjaman ini sudah pernah diperpanjang sebelumnya.');
        }

        if ($borrowing->due_date && $borrowing->due_date->isPast()) {
            return back()->with('error', 'Peminjaman sudah melewati jatuh tempo dan tidak dapat diperpanjang.');
        }

        $borrowing->update([
            'due_date'    => $borrowing->due_date ? $borrowing->due_date->addDays(3) : now()->addDays(3),
            'is_extended' => true,
        ]);

        return back()->with('success', 'Masa peminjaman berhasil diperpanjang 3 hari.');
    }

    /**
     * Mengajukan permintaan perpanjangan peminjaman kepada petugas
     */
    public function requestExtension($id)
    {
        $member = $this->getActiveMember();

        if (! $member) {
            return back()->with('error', 'Data anggota tidak valid.');
        }

        $borrowing = Borrowing::where('id', $id)
            ->where('member_id', $member->id)
            ->firstOrFail();

        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'Hanya peminjaman aktif yang dapat diajukan perpanjangan.');
        }

        if ($borrowing->is_extended) {
            return back()->with('error', 'Peminjaman ini sudah pernah diperpanjang.');
        }

        if ($borrowing->extension_requested) {
            return back()->with('error', 'Permintaan perpanjangan sudah diajukan dan sedang menunggu konfirmasi petugas.');
        }

        $borrowing->update([
            'extension_requested' => true,
        ]);

        return back()->with('success', 'Permintaan perpanjangan berhasil diajukan. Menunggu persetujuan petugas.');
    }

    /**
     * Membatalkan booking online oleh member sendiri
     */
    public function cancel($id)
    {
        $member = $this->getActiveMember();

        if (! $member) {
            return back()->with('error', 'Data anggota tidak valid.');
        }

        $borrowing = Borrowing::with('details.book')
            ->where('id', $id)
            ->where('member_id', $member->id)
            ->firstOrFail();

        if ($borrowing->status !== 'booked') {
            return back()->with('error', 'Hanya booking online yang belum diambil yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($borrowing) {
            foreach ($borrowing->details as $detail) {
                if ($detail->book) {
                    $detail->book->increment('stock', $detail->quantity);
                }
            }

            $borrowing->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
