@extends('layouts.main')

@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0 text-primary fw-bold mb-4">Tambah Transaksi</h1>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <form action="{{ route('transaksi.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pembeli</label>
                                <select class="form-control rounded-3" name="id_pembeli" required>
                                    <option value="">-- Pilih Pembeli --</option>
                                    @foreach($pembelis as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_pembeli }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Kasir</label>
                                <select class="form-control rounded-3" name="id_kasir" required>
                                    <option value="">-- Pilih Kasir --</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="buku-section">
                                <div class="buku-item border rounded-3 p-3 mb-3 bg-light">
                                    <div class="row g-3 align-items-end">

                                        <div class="col-md-3">
                                            <label class="form-label fw-semibold">Buku</label>
                                            <select class="form-control rounded-3 buku-select" name="id_buku[]" required>
                                                <option value="">-- Pilih Buku --</option>
                                                @foreach($bukus as $b)
                                                    <option value="{{ $b->id }}" data-harga="{{ $b->harga }}">
                                                        {{ $b->judul_buku }} - Rp{{ number_format($b->harga, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="form-label fw-semibold">Jenis</label>
                                            <select class="form-control rounded-3" name="id_jenis[]" required>
                                                <option value="">-- Pilih Jenis --</option>
                                                @foreach($jenis as $j)
                                                    <option value="{{ $j->id }}">{{ $j->nama_jenis }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="form-label fw-semibold">Jumlah</label>
                                            <input type="number" name="jumlah[]" class="form-control rounded-3 jumlah-input"
                                                min="1" value="1" required>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label fw-semibold">Diskon</label>
                                            <select class="form-control rounded-3 diskon-select" name="id_diskon[]">
                                                <option value="" data-persen="0">-- Pilih Diskon --</option>
                                                @foreach($diskons as $d)
                                                    <option value="{{ $d->id }}" data-persen="{{ $d->persentase }}">
                                                        {{ $d->nama_diskon }} ({{ $d->persentase }}%)</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-2 text-center">
                                            <button type="button" class="btn btn-danger btn-sm remove-buku">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <!-- optional: tampilkan subtotal tiap baris (non-required) -->
                                        <div class="col-12 mt-2">
                                            <small class="text-muted">Subtotal baris: <span class="baris-subtotal">Rp
                                                    0</span></small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 mt-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="add-buku">
                                    <i class="bi bi-plus-circle"></i> Tambah Buku
                                </button>
                            </div>

                            <!-- Total & pembayaran -->
                            <div class="row mt-3 g-3 align-items-center">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Total Harga</label>
                                    <div class="form-control rounded-3" id="display_total">Rp 0</div>
                                    <input type="hidden" name="total_harga" id="total_harga" value="0">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Metode Pembayaran</label>
                                    <select id="metode_pembayaran" class="form-control rounded-3" name="metode_pembayaran"
                                        required>
                                        <option value="">-- Pilih Metode --</option>
                                        <option value="Cash">Cash</option>
                                        <option value="QRIS">QRIS</option>
                                        <option value="Debit">Debit</option>
                                    </select>
                                </div>

                                <div class="col-md-4" id="uang-section" style="display:none;">
                                    <label class="form-label fw-semibold">Uang Diterima (Tunai)</label>
                                    <input type="number" step="100" id="uang_diterima" name="uang_diterima"
                                        class="form-control rounded-3" placeholder="Masukkan jumlah uang" min="0">
                                    <small class="text-muted">Kembalian: <span id="uang_kembalian_display">-</span></small>
                                </div>
                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const bukuSection = document.getElementById('buku-section');
                                    const addBtn = document.getElementById('add-buku');
                                    const metodePembayaran = document.getElementById('metode_pembayaran');
                                    const uangSection = document.getElementById('uang-section');
                                    const uangDiterimaInput = document.getElementById('uang_diterima');
                                    const uangKembalianDisplay = document.getElementById('uang_kembalian_display');
                                    const totalHargaInput = document.getElementById('total_harga');
                                    const displayTotal = document.getElementById('display_total');

                                    // fungsi untuk format rupiah
                                    function formatRupiah(num) {
                                        return 'Rp ' + Number(num).toLocaleString('id-ID');
                                    }

                                    // hitung subtotal baris
                                    function calcRowSubtotal(itemEl) {
                                        const bukuSelect = itemEl.querySelector('.buku-select');
                                        const diskonSelect = itemEl.querySelector('.diskon-select');
                                        const jumlahInput = itemEl.querySelector('.jumlah-input');
                                        const subtotalEl = itemEl.querySelector('.baris-subtotal');

                                        const harga = parseFloat(bukuSelect.selectedOptions[0]?.dataset.harga || 0);
                                        const jumlah = parseInt(jumlahInput.value || 0);
                                        const persen = parseFloat(diskonSelect.selectedOptions[0]?.dataset.persen || 0);

                                        const hargaAsli = harga * jumlah;
                                        const potongan = hargaAsli * (persen / 100);
                                        const subtotal = Math.max(0, hargaAsli - potongan);

                                        subtotalEl.textContent = formatRupiah(subtotal);
                                        return subtotal;
                                    }

                                    // hitung total semua baris
                                    function recalcTotal() {
                                        let total = 0;
                                        const items = bukuSection.querySelectorAll('.buku-item');
                                        items.forEach(it => {
                                            total += calcRowSubtotal(it);
                                        });
                                        totalHargaInput.value = total;
                                        displayTotal.textContent = formatRupiah(total);

                                        // update kembalian jika uang diterima ada
                                        const uangDiterima = parseFloat(uangDiterimaInput?.value || 0);
                                        if (metodePembayaran.value === 'Cash') {
                                            const kembalian = Math.max(0, uangDiterima - total);
                                            uangKembalianDisplay.textContent = (kembalian > 0) ? formatRupiah(kembalian) : '-';
                                        } else {
                                            uangKembalianDisplay.textContent = '-';
                                        }
                                    }

                                    // attach listeners pada satu item
                                    function attachItemListeners(itemEl) {
                                        itemEl.querySelector('.buku-select').addEventListener('change', recalcTotal);
                                        itemEl.querySelector('.diskon-select').addEventListener('change', recalcTotal);
                                        itemEl.querySelector('.jumlah-input').addEventListener('input', function () {
                                            if (this.value < 1) this.value = 1;
                                            recalcTotal();
                                        });
                                    }

                                    // initial attach untuk item pertama
                                    bukuSection.querySelectorAll('.buku-item').forEach(attachItemListeners);

                                    // add new item
                                    addBtn.addEventListener('click', function () {
                                        const firstItem = bukuSection.querySelector('.buku-item');
                                        const newItem = firstItem.cloneNode(true);

                                        // reset new item values
                                        newItem.querySelectorAll('input').forEach(input => {
                                            if (input.type === 'number') input.value = 1;
                                            else input.value = '';
                                        });
                                        newItem.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
                                        newItem.querySelector('.baris-subtotal').textContent = formatRupiah(0);

                                        bukuSection.appendChild(newItem);
                                        attachItemListeners(newItem);
                                        recalcTotal();
                                    });

                                    // remove item (event delegation)
                                    bukuSection.addEventListener('click', function (e) {
                                        if (e.target.closest('.remove-buku')) {
                                            const items = bukuSection.querySelectorAll('.buku-item');
                                            if (items.length > 1) {
                                                e.target.closest('.buku-item').remove();
                                                recalcTotal();
                                            } else {
                                                alert('Minimal 1 buku harus ada dalam transaksi.');
                                            }
                                        }
                                    });

                                    // metode pembayaran toggle uang section
                                    metodePembayaran.addEventListener('change', function () {
                                        if (this.value === 'Cash') {
                                            uangSection.style.display = 'block';
                                        } else {
                                            uangSection.style.display = 'none';
                                            uangDiterimaInput.value = '';
                                            uangKembalianDisplay.textContent = '-';
                                        }
                                        recalcTotal();
                                    });

                                    // uang diterima change -> update kembalian
                                    uangDiterimaInput.addEventListener('input', recalcTotal);

                                    // initial calc
                                    recalcTotal();

                                    // sebelum submit: optional check to prevent submit if uang kurang (double-check client-side)
                                    const form = document.querySelector('form[action="{{ route('transaksi.store') }}"]');
                                    form.addEventListener('submit', function (e) {
                                        const metode = metodePembayaran.value;
                                        const total = parseFloat(totalHargaInput.value || 0);
                                        const uang = parseFloat(uangDiterimaInput.value || 0);

                                        if (metode === 'Cash' && uang < total) {
                                            e.preventDefault();
                                            Swal.fire({
                                                title: 'Pembayaran kurang',
                                                text: 'Uang yang diterima tidak cukup untuk membayar total transaksi.',
                                                icon: 'error'
                                            });
                                            return false;
                                        }
                                    });
                                });
                            </script>


                            <div class="mt-4 d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary px-4">Simpan Transaksi</button>
                                <a href="{{ route('transaksi.index') }}" class="btn btn-warning text-white px-4">Kembali</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bukuSection = document.getElementById('buku-section');
            const addBtn = document.getElementById('add-buku');

            addBtn.addEventListener('click', function () {
                const firstItem = bukuSection.querySelector('.buku-item');
                const newItem = firstItem.cloneNode(true);

                newItem.querySelectorAll('input').forEach(input => input.value = '');
                newItem.querySelectorAll('select').forEach(select => select.selectedIndex = 0);

                bukuSection.appendChild(newItem);
            });

            bukuSection.addEventListener('click', function (e) {
                if (e.target.closest('.remove-buku')) {
                    const items = bukuSection.querySelectorAll('.buku-item');
                    if (items.length > 1) {
                        e.target.closest('.buku-item').remove();
                    } else {
                        alert('Minimal 1 buku harus ada dalam transaksi.');
                    }
                }
            });
        });
    </script>

    {{-- SweetAlert --}}
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'BERHASIL!',
                text: '{{ session("success") }}',
                icon: 'success',
                confirmButtonText: 'Oke',
                confirmButtonColor: '#3085d6'
            });
        </script>
    @endif
@endsection