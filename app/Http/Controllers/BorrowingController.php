<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'details.book'])
            ->latest()
            ->paginate(10);

        return view('admin.borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::all();
        $books = Book::where('stok', '>', 0)->get();

        return view('admin.borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'book_ids' => ['required', 'array', 'min:1'],
            'book_ids.*' => ['required', 'distinct', 'exists:books,id'],
            'jumlah' => ['required', 'array'],
            'jumlah.*' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {

            $member = Member::findOrFail($validated['member_id']);

            // Hitung jumlah buku yang masih dipinjam anggota
            $pinjamanAktif = Borrowing::where('member_id', $member->id)
                ->where('status', 'dipinjam')
                ->with('details')
                ->get()
                ->sum(function ($borrowing) {
                    return $borrowing->details->sum('jumlah');
                });

            $jumlahBaru = array_sum($validated['jumlah']);

            if (($pinjamanAktif + $jumlahBaru) > 3) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'book_ids' => 'Maksimal peminjaman adalah 3 buku.',
                ]);
            }

            // Periksa stok semua buku
            foreach ($validated['book_ids'] as $index => $bookId) {
                $book = Book::whereKey($bookId)->lockForUpdate()->firstOrFail();
                $jumlah = $validated['jumlah'][$index];

                if ($book->stok < $jumlah) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'book_ids' => 'Stok buku ' . $book->judul . ' tidak mencukupi.',
                    ]);
                }
            }

            // Buat data peminjaman
            $borrowing = Borrowing::create([
                'member_id' => $member->id,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
                'status' => 'dipinjam',
                'total_denda' => 0,
            ]);

            // Simpan detail dan kurangi stok
            foreach ($validated['book_ids'] as $index => $bookId) {
                $jumlah = $validated['jumlah'][$index];

                $borrowing->details()->create([
                    'book_id' => $bookId,
                    'jumlah' => $jumlah,
                    'denda' => 0,
                ]);

                Book::whereKey($bookId)->decrement('stok', $jumlah);
            }
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Peminjaman buku berhasil dicatat.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'details.book']);

        return view('admin.borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        return redirect()->route('borrowings.index');
    }

    
public function update(Request $request, Borrowing $borrowing)
{
    if ($borrowing->status === 'dikembalikan') {
        return redirect()->route('borrowings.show', $borrowing->id)
            ->with('error', 'Buku sudah dikembalikan sebelumnya.');
    }

    DB::transaction(function () use ($borrowing) {
        $borrowing->load('details.book');

        $tanggalKembali = now()->startOfDay();
        $tanggalJatuhTempo = $borrowing->tanggal_jatuh_tempo;

        $hariTerlambat = $tanggalKembali->gt($tanggalJatuhTempo)
            ? (int) $tanggalJatuhTempo->diffInDays($tanggalKembali)
            : 0;

        $totalDenda = 0;

        foreach ($borrowing->details as $detail) {
            $denda = $hariTerlambat * 1000 * $detail->jumlah;

            $detail->update([
                'denda' => $denda,
            ]);

            $detail->book->increment('stok', $detail->jumlah);

            $totalDenda += $denda;
        }

        $borrowing->update([
            'tanggal_kembali' => $tanggalKembali->toDateString(),
            'total_denda' => $totalDenda,
            'status' => 'dikembalikan',
        ]);
    });

    return redirect()->route('borrowings.show', $borrowing->id)
        ->with('success', 'Buku berhasil dikembalikan dan denda telah dihitung.');
}


    public function destroy(Borrowing $borrowing)
    {
        return redirect()->route('borrowings.index')
            ->with('error', 'Data peminjaman tidak dapat dihapus.');
    }


// Menampilkan peminjaman milik anggota yang login
public function memberIndex()
{
    $member = Member::where('user_id', Auth::id())->firstOrFail();

    $borrowings = Borrowing::with('details.book')
        ->where('member_id', $member->id)
        ->latest()
        ->paginate(10);

    return view('anggota.peminjaman', compact('borrowings'));
}

// Proses anggota meminjam buku
public function memberStore(Book $book)
{
    $member = Member::where('user_id', Auth::id())->firstOrFail();

    DB::transaction(function () use ($member, $book) {

        $member = Member::whereKey($member->id)
            ->lockForUpdate()
            ->firstOrFail();

        $jumlahAktif = Borrowing::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->with('details')
            ->get()
            ->sum(fn ($item) => $item->details->sum('jumlah'));

        if ($jumlahAktif >= 3) {
            throw ValidationException::withMessages([
                'book' => 'Maksimal peminjaman adalah 3 buku aktif.',
            ]);
        }

        $book = Book::whereKey($book->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($book->stok < 1) {
            throw ValidationException::withMessages([
                'book' => 'Stok buku sedang tidak tersedia.',
            ]);
        }

        $borrowing = Borrowing::create([
            'member_id' => $member->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
            'status' => 'dipinjam',
            'total_denda' => 0,
        ]);

        $borrowing->details()->create([
            'book_id' => $book->id,
            'jumlah' => 1,
            'denda' => 0,
        ]);

        $book->decrement('stok', 1);
    });

    return redirect()->route('anggota.peminjaman')
        ->with('success', 'Buku berhasil dipinjam.');
}

}
