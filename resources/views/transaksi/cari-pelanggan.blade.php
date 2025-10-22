<form action="" method="get" id="formCariPelanggan">
    <div class="input-group">
        <input type="text" class="form-control" placeholder="Nama Pelanggan" id="searchPelanggan">
        <div class="input-group-append">
            <button type="button" class="btn btn-primary" id="btnCariPelanggan">
                Cari
            </button>
        </div>
    </div>
</form>
<table class="table table-sm mt-3">
    <thead>
        <tr>
            <th colspan="2" class="border-0"> Hasil Pencarian :</th>
        </tr>
    </thead>
    <tbody id="resultPelanggan"></tbody>
</table>

<!-- Modal for Customer Search -->
<div class="modal fade" id="modalCariPelanggan" tabindex="-1" role="dialog" aria-labelledby="modalCariPelangganLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCariPelangganLabel">Cari Pelanggan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Customer Search Form -->
        <form id="formModalCariPelanggan">
          <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Nama Pelanggan" id="searchModalPelanggan">
            <div class="input-group-append">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Cari
              </button>
            </div>
          </div>
        </form>

        <!-- Search Results -->
        <table class="table table-sm">
          <thead>
            <tr>
              <th colspan="2" class="border-0">Hasil Pencarian :</th>
            </tr>
          </thead>
          <tbody id="resultModalPelanggan">
            <tr>
              <td colspan="2" class="text-center text-muted">
                <i class="fas fa-search mr-2"></i>
                Ketik minimal 3 karakter untuk mencari
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.7.32/sweetalert2.all.min.js"></script>

<script>
    $(function() {
        // Event handler untuk tombol "Cari" yang ditandai dengan lingkaran biru
        $('#btnCariPelanggan').on('click', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Pilih opsi pelanggan',
                text: 'Pilih salah satu opsi di bawah ini',
                icon: 'question',
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: '<i class="fas fa-database"></i> Cari dari database',
                denyButtonText: '<i class="fas fa-user"></i> Pelanggan umum',
                cancelButtonText: '<i class="fas fa-times"></i> Batal',
                confirmButtonColor: '#6f42c1',
                denyButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                customClass: {
                    confirmButton: 'btn btn-primary mr-2',
                    denyButton: 'btn btn-danger mr-2',
                    cancelButton: 'btn btn-secondary'
                },
                buttonsStyling: false,
                allowOutsideClick: false,
                allowEscapeKey: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Option 1: Cari dari database
                    $('#modalCariPelanggan').modal('show');
                    setTimeout(() => {
                        $('#searchModalPelanggan').focus();
                    }, 500);
                } else if (result.isDenied) {
                    // Option 2: Pelanggan umum
                    setPelangganUmum();
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Pelanggan umum telah dipilih',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
                // Option 3: Batal - tidak melakukan apa-apa
            });
        });

        // Form pencarian dalam modal
        $('#formModalCariPelanggan').on('submit', function(e) {
            e.preventDefault();
            const search = $('#searchModalPelanggan').val();
            if (search.length >= 3) {
                fetchCariPelanggan(search);
            } else {
                $('#resultModalPelanggan').html(`
                    <tr>
                        <td colspan="2" class="text-center text-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Ketik minimal 3 karakter untuk mencari
                        </td>
                    </tr>
                `);
            }
        });

        // Reset modal ketika ditutup
        $('#modalCariPelanggan').on('hidden.bs.modal', function() {
            $('#searchModalPelanggan').val('');
            $('#resultModalPelanggan').html(`
                <tr>
                    <td colspan="2" class="text-center text-muted">
                        <i class="fas fa-search mr-2"></i>
                        Ketik minimal 3 karakter untuk mencari
                    </td>
                </tr>
            `);
        });
    });

    // Function untuk mencari pelanggan
    function fetchCariPelanggan(search) {
        // Tampilkan loading
        $('#resultModalPelanggan').html(`
            <tr>
                <td colspan="2" class="text-center">
                    <i class="fas fa-spinner fa-spin mr-2"></i>
                    Mencari pelanggan...
                </td>
            </tr>
        `);

        $.getJSON("/transaksi/pelanggan", {
            search: search
        }, function(response) {
            $('#resultModalPelanggan').html('');
            
            if (response.length > 0) {
                response.forEach(item => {
                    addResultModalPelanggan(item);
                });
            } else {
                $('#resultModalPelanggan').html(`
                    <tr>
                        <td colspan="2" class="text-center text-muted">
                            <i class="fas fa-search mr-2"></i>
                            Tidak ada pelanggan ditemukan
                        </td>
                    </tr>
                `);
            }
        }).fail(function() {
            $('#resultModalPelanggan').html(`
                <tr>
                    <td colspan="2" class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Terjadi kesalahan saat mencari pelanggan
                    </td>
                </tr>
            `);
        });
    }

    // Function untuk menambahkan hasil pencarian pelanggan ke modal
    function addResultModalPelanggan(item) {
        const { id, nama } = item;

        const btn = `<button type="button" class="btn btn-sm btn-success" onclick="addPelangganFromModal(${id}, '${nama}')">
            <i class="fas fa-check mr-1"></i> Pilih
        </button>`;

        const row = `<tr>
            <td>${nama}</td>
            <td class="text-right">${btn}</td>
        </tr>`;
        
        $('#resultModalPelanggan').append(row);
    }

    // Function untuk set pelanggan umum
    function setPelangganUmum() {
        // Hapus pelanggan dari session cart jika ada
        $.post("/transaksi/pelanggan/remove", {
            _token: "{{ csrf_token() }}"
        }, function(response) {
            // Update cart untuk reflect perubahan
            fetchCart();
        }, "json").fail(function() {
            console.log('Error removing customer from cart');
        });
    }

    // Global function untuk menambah pelanggan yang dipilih dari modal
    function addPelangganFromModal(id, nama) {
        // Tampilkan loading di SweetAlert
        Swal.fire({
            title: 'Memproses...',
            text: 'Sedang menambahkan pelanggan',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.post("/transaksi/pelanggan", {
            id: id,
            _token: "{{ csrf_token() }}"
        }, function(response) {
            // Tutup modal
            $('#modalCariPelanggan').modal('hide');
            
            // Clear form pencarian
            $('#searchModalPelanggan').val('');
            $('#resultModalPelanggan').html(`
                <tr>
                    <td colspan="2" class="text-center text-muted">
                        <i class="fas fa-search mr-2"></i>
                        Ketik minimal 3 karakter untuk mencari
                    </td>
                </tr>
            `);

            // Update cart untuk reflect customer yang dipilih
            fetchCart();

            // Tampilkan pesan sukses
            Swal.fire({
                title: 'Berhasil!',
                text: `Pelanggan "${nama}" telah dipilih`,
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }, "json").fail(function() {
            Swal.fire({
                title: 'Error!',
                text: 'Terjadi kesalahan saat menambahkan pelanggan',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
    }

    // Legacy functions untuk kompatibilitas (jika masih digunakan di tempat lain)
    function addResultPelanggan(item) {
        // Function ini tetap ada untuk kompatibilitas dengan kode yang sudah ada
        const { id, nama } = item;

        const btn = `<button type="button" class="btn btn-xs btn-success" onclick="addPelanggan(${id})">
            Add
        </button>`;

        const row = `<tr>
            <td>${nama}</td>
            <td class="text-right">${btn}</td>
        </tr>`;
        $('#resultPelanggan').append(row)
    }

    function addPelanggan(id) {
        $.post("/transaksi/pelanggan", {
            id: id,
            _token: "{{ csrf_token() }}"
        },
        function(response) {
            fetchCart();
        }, "json")
    }
</script>
@endpush