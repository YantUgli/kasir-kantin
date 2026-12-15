@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Kasir Kantin')
@section('heading', 'Riwayat Transaksi')

@section('content')

<div class="welcome">
    <h2>Riwayat Transaksi 🧾</h2>
    <p>Daftar seluruh transaksi penjualan kantin.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="dashboard-panel">

    <form action="{{ route('transactions.index') }}" method="GET"
          style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">

        <input
            type="text"
            name="search"
            placeholder="Cari nomor invoice atau nama barang..."
            value="{{ request('search') }}"
            style="flex:1; min-width:200px; padding:10px; border:1px solid #ddd; border-radius:8px;"
        >

        <input
            type="date"
            name="date"
            value="{{ request('date') }}"
            style="padding:10px; border:1px solid #ddd; border-radius:8px;"
        >

        <button type="submit"
                style="padding:10px 18px; border:0; border-radius:8px; background:#78977b; color:white; cursor:pointer;">
            Cari
        </button>

        <a href="{{ route('transactions.index') }}"
           style="padding:10px 18px; border-radius:8px; background:#eee; text-decoration:none; color:#333;">
            Reset
        </a>
    </form>

    <div class="table-wrapper">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Invoice</th>
                    <th>Tanggal</th>
                    <th>Jumlah Barang</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Kembalian</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transactions->firstItem() + $loop->index }}</td>

                        <td>{{ $transaction->invoice_number }}</td>

                        <td>
                            {{ $transaction->transaction_date->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $transaction->items->sum('quantity') }} barang
                        </td>

                        <td>
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                        </td>

                        <td style="white-space:nowrap;">
                            <a href="{{ route('transactions.show', $transaction->id) }}"
                               style="color:#547b59; text-decoration:none; font-weight:bold;">
                                Detail
                            </a>

                            |

                            <a href="{{ route('cashier.receipt', $transaction->id) }}"
                               target="_blank"
                               style="color:#547b59; text-decoration:none; font-weight:bold;">
                                Cetak
                            </a>

                            |

                            <form action="{{ route('transactions.destroy', $transaction->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok barang akan dikembalikan.');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        style="border:0; background:none; color:#d9534f; font-weight:bold; cursor:pointer;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:25px;">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $transactions->links() }}
    </div>

</div>

@endsection
