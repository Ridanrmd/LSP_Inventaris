<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'petugas' || $user->role === 'admin') {
            $loans = Loan::with(['item', 'user', 'approver'])->latest()->paginate(10);
        } else {
            $loans = Loan::with('item')->where('user_id', $user->id)->latest()->paginate(10);
        }

        return view('loans.index', compact('loans'));
    }

    public function create(Request $request)
    {
        $items = Item::where('status', 'tersedia')->orderBy('name')->paginate(10);

        return view('loans.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($item->status !== 'tersedia') {
            return back()->withErrors(['item_id' => 'Barang tidak tersedia untuk dipinjam saat ini.']);
        }

        $loan = Loan::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'quantity' => $validated['quantity'],
            'requested_at' => now(),
            'status' => 'pending',
            'note' => $validated['note'] ?? null,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'request_loan',
            'subject_type' => Loan::class,
            'subject_id' => $loan->id,
            'description' => 'Permintaan peminjaman barang: '.$item->name,
        ]);

        return redirect()->route(auth()->user()->role.'.loans.index')->with('success', 'Permintaan peminjaman berhasil dikirim.');
    }

    public function approve(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan pending yang dapat disetujui.');
        }

        $loan->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        $loan->item->update(['status' => 'dipinjam']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'approve_loan',
            'subject_type' => Loan::class,
            'subject_id' => $loan->id,
            'description' => 'Menyetujui peminjaman barang: '.$loan->item->name,
        ]);

        return back()->with('success', 'Permintaan peminjaman disetujui.');
    }

    public function reject(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan pending yang dapat ditolak.');
        }

        $loan->update(['status' => 'rejected']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'reject_loan',
            'subject_type' => Loan::class,
            'subject_id' => $loan->id,
            'description' => 'Menolak peminjaman barang: '.$loan->item->name,
        ]);

        return back()->with('success', 'Permintaan peminjaman ditolak.');
    }

    public function returnItem(Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return back()->with('error', 'Hanya peminjaman yang disetujui yang bisa dikembalikan.');
        }

        $loan->update([
            'status' => 'returned',
            'return_date' => now(),
        ]);

        $loan->item->update(['status' => 'tersedia']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'return_loan',
            'subject_type' => Loan::class,
            'subject_id' => $loan->id,
            'description' => 'Barang dikembalikan: '.$loan->item->name,
        ]);

        return back()->with('success', 'Barang berhasil dikembalikan.');
    }
}
