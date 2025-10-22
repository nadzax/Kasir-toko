<div class="card card-orange card-outline">
  <div class="card-body">
    <h3 class="m-0 text-right">Rp <span id="totalJumlah">0</span> ,—</h3>
  </div>
</div>

<form action="{{ route('transaksi.store') }}" method="POST" class="card card-orange card-outline">
  @csrf
  <div class="card-body">
    <p class="text-right">
      Tanggal : {{ $tanggal }}
    </p>

    <div class="row">
      <div class="col">
        <label>Nama Pelanggan</label>
        <input type="text" id="namaPelanggan"
          class="form-control @error('pelanggan_id') is-invalid @enderror"
          disabled>
        @error('pelanggan_id')
        <div class="invalid-feedback">
          {{ $message }}
        </div>
        @enderror

        <input type="hidden" name="pelanggan_id" id="pelangganId">

      </div>
      <div class="col">
        <label>Nama Kasir</label>
        <input type="text" class="form-control" value="{{ $nama_kasir }}" disabled>
      </div>
    </div>

    <table class="table table-striped table-hover table-bordered mt-3">
      <thead>
        <tr>
          <th>Nama Produk</th>
          <th>Qty</th>
          <th>Harga</th>
          <th>Sub Total</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="resultCart">
        <tr>
          <td colspan="5" class="text-center">Tidak ada data.</td>
        </tr>
      </tbody>
    </table>

    <div class="row mt-3">
      <div class="col-2 offset-6">
        <p>Sub Total</p>
        <p>Pajak 10 %</p>
        <p id="diskonProdukLabel" style="display: none;">Diskon Produk</p>
        <p id="diskonLabel" style="display: none;">Diskon Transaksi</p>
        <p><strong>Total Bayar</strong></p>
      </div>
      <div class="col-4 text-right">
        <p id="subtotal">0</p>
        <p id="taxAmount">0</p>
        <p id="diskonProdukAmount" style="display: none; color: green;">- 0</p>
        <p id="diskonAmount" style="display: none; color: green;">- 0</p>
        <p><strong id="total">0</strong></p>
      </div>
    </div>


    <!-- Alert Diskon -->
    <div id="diskonAlert" class="alert alert-success" style="display: none;">
      <i class="fas fa-tag mr-2"></i>
      <span id="diskonText"></span>
    </div>

    <div class="col-6 offset-6">
      <hr class="mt-0">
      <div class="input-group">
        <div class="input-group-prepend">
          <span class="input-group-text">Cash</span>
        </div>
        <input type="text" name="cash" class="form-control @error('cash') is-invalid @enderror"
          placeholder="Jumlah Cash" value="{{ old('cash') }}">
      </div>
      <input type="hidden" name="total_bayar" id="totalBayar">
      @error('cash')
      <div class="invalid-feedback d-block">
        {{ $message }}
      </div>
      @enderror
    </div>

    <div class="col-12 form-inline mt-3">
      <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mr-2">Ke Transaksi</a>
      <a href="{{ route('cart.clear') }}" class="btn btn-danger">Kosongkan</a>
      <button type="submit" class="btn btn-success ml-auto">
        <i class="fas fa-money-bill-wave mr-2"></i> Bayar Transaksi
      </button>
    </div>
  </div>
</form>

@push('scripts')
<script>
  $(function() {
    fetchCart();
  });

  function fetchCart() {
    $.getJSON('/cart', function(response) {
      $('#resultCart').empty();

      const {
        items,
        subtotal,
        tax_amount,
        total,
        extra_info,
        diskon,
        diskon_nominal,
        total_after_discount
      } = response;

      $('#subtotal').html(rupiah(subtotal));
      $('#taxAmount').html(rupiah(tax_amount));

      // Hitung diskon per produk
      let totalDiskonProduk = 0;
      if (items && Object.keys(items).length > 0) {
        for (const property in items) {
          const item = items[property];
          if (item.extra_info && item.extra_info.harga_asli && item.extra_info.diskon_nominal > 0) {
            totalDiskonProduk += item.extra_info.diskon_nominal * item.quantity;
          }
        }
      }

      // Tampilkan Diskon Produk kalau ada
      if (totalDiskonProduk > 0) {
        $('#diskonProdukLabel, #diskonProdukAmount').show();
        $('#diskonProdukAmount').html('- ' + rupiah(totalDiskonProduk));
      } else {
        $('#diskonProdukLabel, #diskonProdukAmount').hide();
      }

      // Handle diskon transaksi (global)
      if (diskon && diskon_nominal > 0) {
        $('#diskonLabel, #diskonAmount').show();
        $('#diskonAmount').html('- ' + rupiah(diskon_nominal));
        $('#total, #totalJumlah').html(rupiah(total_after_discount));
        $('#totalBayar').val(total_after_discount);

        let diskonText = '';
        if (diskon.jenis === 'persen') {
          diskonText = `Selamat! Anda mendapat diskon ${diskon.nilai}% (${diskon.nama})`;
        } else {
          diskonText = `Selamat! Anda mendapat diskon Rp ${rupiah(diskon.nilai)} (${diskon.nama})`;
        }
        $('#diskonText').text(diskonText);
        $('#diskonAlert').show();
      } else {
        $('#diskonLabel, #diskonAmount, #diskonAlert').hide();
        $('#total, #totalJumlah').html(rupiah(total));
        $('#totalBayar').val(total);
      }

      // Render ulang daftar produk
      if (!items || Object.keys(items).length === 0) {
        $('#resultCart').html('<tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>');
      } else {
        for (const property in items) {
          addRow(items[property]);
        }
      }

      // Pelanggan info
      if (extra_info && extra_info.pelanggan) {
        const {
          id,
          nama
        } = extra_info.pelanggan;
        $('#namaPelanggan').val(nama);
        $('#pelangganId').val(id);
      }
    });
  }


  function addRow(item) {
    const {
      hash,
      title,
      quantity,
      price,
      total_price,
      extra_info
    } = item;

    let btn = `
  <div class="d-flex justify-content-between align-items-center">
    <div>
      <button type="button" class="btn btn-xs btn-success mr-1" onclick="ePut('${hash}',1)">
        <i class="fas fa-plus"></i>
      </button>
      <button type="button" class="btn btn-xs btn-primary mr-1" onclick="ePut('${hash}',-1)">
        <i class="fas fa-minus"></i>
      </button>
    </div>
    <div>
      <button type="button" class="btn btn-xs btn-danger" onclick="eDel('${hash}')">
        <i class="fas fa-trash"></i>
      </button>
    </div>
  </div>`;


    // Tampilkan harga asli + harga diskon
    let priceDisplay = rupiah(price);
    if (extra_info && extra_info.harga_asli && extra_info.diskon_nominal > 0) {
      priceDisplay = `<span class="text-muted"><s>${rupiah(extra_info.harga_asli)}</s></span><br>
                        <span class="text-success">${rupiah(price)}</span>`;
    }

    // Tambahkan keterangan diskon di bawah nama produk
    let titleDisplay = title;
    if (extra_info && extra_info.diskon_nominal > 0) {
      titleDisplay += `<br><small class="text-success"><i class="fas fa-tag"></i> Diskon -${rupiah(extra_info.diskon_nominal)}</small>`;
    }

    const row = `<tr>
                   <td>${titleDisplay}</td>
                   <td>${quantity}</td>
                   <td>${priceDisplay}</td>
                   <td>${rupiah(total_price)}</td>
                   <td>${btn}</td>
                 </tr>`;

    $('#resultCart').append(row);
  }


  function rupiah(number) {
    return new Intl.NumberFormat("id-ID").format(number);
  }

  function ePut(hash, qty) {
    $.ajax({
      type: "POST",
      url: "/cart/" + hash,
      data: {
        _method: "PUT",
        _token: "{{ csrf_token() }}",
        qty: qty
      },
      dataType: "json",
      success: fetchCart
    });
  }

  function eDel(hash) {
    $.ajax({
      type: "POST",
      url: "/cart/" + hash,
      data: {
        _method: "DELETE",
        _token: "{{ csrf_token() }}"
      },
      dataType: "json",
      success: fetchCart
    });
  }
</script>
@endpush