<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookApiController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with(['category', 'publisher'])
            ->when($request->search, function ($query, $search) {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%");
            })
            ->when($request->category_id, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil ditampilkan',
            'data' => BookResource::collection($books),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'publisher_id' => 'required|exists:publishers,id',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'tahun_terbit' => 'required|integer',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors(),
            ], 422);
        }

        $book = Book::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data' => new BookResource($book),
        ], 201);
    }

    public function show(Book $book)
    {
        $book->load(['category', 'publisher']);

        return response()->json([
            'success' => true,
            'message' => 'Detail buku berhasil ditampilkan',
            'data' => new BookResource($book),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'sometimes|required|exists:categories,id',
            'publisher_id' => 'sometimes|required|exists:publishers,id',
            'judul' => 'sometimes|required|string|max:255',
            'penulis' => 'sometimes|required|string|max:255',
            'isbn' => 'sometimes|required|string|unique:books,isbn,' . $book->id,
            'tahun_terbit' => 'sometimes|required|integer',
            'stok' => 'sometimes|required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors(),
            ], 422);
        }

        $book->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil diperbarui',
            'data' => new BookResource($book),
        ]);
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus',
            'data' => null,
        ]);
    }


public function borrow(Request $request)
{
    $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
        'member_id' => 'required|exists:members,id',
        'book_id' => 'required|exists:books,id',
        'jumlah' => 'required|integer|min:1',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'data' => $validator->errors(),
        ], 422);
    }

    try {
        $borrowing = \Illuminate\Support\Facades\DB::transaction(function () use ($request) {

            $member = \App\Models\Member::findOrFail($request->member_id);

            $book = \App\Models\Book::whereKey($request->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $activeBooks = \App\Models\BorrowingDetail::whereHas('borrowing', function ($query) use ($member) {
                $query->where('member_id', $member->id)
                    ->where('status', 'dipinjam');
            })->sum('jumlah');

            if ($activeBooks + $request->jumlah > 3) {
                throw new \Exception('Anggota maksimal meminjam 3 buku aktif.');
            }

            if ($book->stok < $request->jumlah) {
                throw new \Exception('Stok buku tidak mencukupi.');
            }

            $borrowing = \App\Models\Borrowing::create([
                'member_id' => $member->id,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
                'status' => 'dipinjam',
                'total_denda' => 0,
            ]);

            \App\Models\BorrowingDetail::create([
                'borrowing_id' => $borrowing->id,
                'book_id' => $book->id,
                'jumlah' => $request->jumlah,
                'denda' => 0,
            ]);

            $book->decrement('stok', $request->jumlah);

            return $borrowing;
        });

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil dibuat',
            'data' => $borrowing->load('details.book'),
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'data' => null,
        ], 422);
    }
}

}
