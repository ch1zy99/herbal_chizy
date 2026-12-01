<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FrontendController extends Controller
{
    public function __construct()
    {
        // Set timezone untuk Indonesia
        config(['app.timezone' => 'Asia/Jakarta']);
    }

    public function index()
    {
        $produks = Produk::all();
        return view('frontend.index', compact('produks'));
    }

    public function produk($id)
    {
        $produk = Produk::findOrFail($id);
        return view('frontend.produk', compact('produk'));
    }

    public function home()
    {
        $produks = Produk::all();
        return view('frontend.index', compact('produks'));
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return view('frontend.produk', compact('produk'));
    }

    /**
     * Proses checkout (HTTP method POST).
     * Pembayaran memakai QRIS statis milik toko, jadi setelah pesanan
     * tersimpan pembeli langsung diarahkan ke halaman QRIS.
     */
    public function checkout(Request $request, $id)
    {
        try {
            $produk = Produk::findOrFail($id);

            $request->validate([
                'nama_pembeli'  => 'required|string|max:255',
                'alamat'        => 'required|string',
                'email_pembeli' => 'required|email',
                'no_hp'         => 'required|string|max:15',
                'jumlah'        => 'required|integer|min:1',
            ]);

            $harga_produk = $produk->harga * $request->jumlah;
            $ongkir       = $request->jumlah * 5000; // Ongkir berdasarkan jumlah
            $total_harga  = $harga_produk + $ongkir;

            $pesanan = new Pesanan();
            $pesanan->produk_id      = $produk->id;
            $pesanan->nama_pembeli   = $request->nama_pembeli;
            $pesanan->alamat         = $request->alamat;
            $pesanan->email_pembeli  = $request->email_pembeli;
            $pesanan->no_hp          = $request->no_hp;
            $pesanan->jumlah         = $request->jumlah;
            $pesanan->total_harga    = $total_harga;
            $pesanan->status         = Pesanan::STATUS_PENDING;
            $pesanan->payment_method = 'QRIS';
            $pesanan->merchant_ref   = 'INV-' . str_pad($produk->id, 3, '0', STR_PAD_LEFT) . '-' . time();
            $pesanan->created_at     = Carbon::now();
            $pesanan->save();

            return redirect()->route('pembayaran', ['id' => $pesanan->id]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Checkout Error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Halaman pembayaran: langsung menampilkan foto QRIS toko.
     */
    public function pembayaran($id)
    {
        $pesanan = Pesanan::with('produk')->findOrFail($id);

        return view('frontend.pembayaran', [
            'pesanan'   => $pesanan,
            'qrisPath'  => config('payment.qris_image'),
            'qrisNama'  => config('payment.qris_merchant'),
        ]);
    }

    /**
     * Konfirmasi "Saya sudah bayar" (HTTP method POST).
     */
    public function konfirmasiPembayaran(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status === Pesanan::STATUS_PENDING) {
            $pesanan->update([
                'status'     => Pesanan::STATUS_WAITING,
                'updated_at' => Carbon::now(),
            ]);
        }

        return redirect()->route('success', ['pesanan' => $pesanan->id])
            ->with('success', 'Terima kasih, pembayaran QRIS Anda akan segera dikonfirmasi admin.');
    }

    /**
     * Unduh foto QRIS toko.
     */
    public function unduhQris()
    {
        $path = public_path(config('payment.qris_image'));

        if (!file_exists($path)) {
            return back()->with('error', 'Foto QRIS belum tersedia. Silakan hubungi admin.');
        }

        $ekstensi = pathinfo($path, PATHINFO_EXTENSION);

        return response()->download($path, 'QRIS-Chizy-Herbal.' . $ekstensi);
    }

    public function success(Request $request)
    {
        $pesanan = $request->query('pesanan')
            ? Pesanan::with('produk')->find($request->query('pesanan'))
            : null;

        return view('frontend.success', compact('pesanan'));
    }
}
