<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Transaction;

class KasController extends Controller {
    public function index() {
        $members = Member::all();
        $history = Transaction::orderBy('created_at', 'desc')->get();
        $saldo = Transaction::where('type', 'in')->sum('amount') - Transaction::where('type', 'out')->sum('amount');
        return view('kas_dashboard', compact('members', 'history', 'saldo'));
    }

    public function storeMember(Request $request) {
        Member::create($request->all());
        return back()->with('success', 'Anggota berhasil ditambah');
    }

    public function updateMember(Request $request, $id) {
        Member::findOrFail($id)->update($request->all());
        return back()->with('success', 'Anggota berhasil diupdate');
    }

    public function destroyMember($id) {
        Member::findOrFail($id)->delete();
        return back()->with('success', 'Anggota berhasil dihapus');
    }

    public function storeTransaction(Request $request) {
        Transaction::create($request->all());
        return back()->with('success', 'Transaksi berhasil dicatat');
    }
} 