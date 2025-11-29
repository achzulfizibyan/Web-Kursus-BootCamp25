<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        $.ajax({
            url: '{{ route('kursus.data') }}',
            method: 'GET',
            success: function(data) {
                let html = '';

                data.forEach(function(kursus) {
                    html += `
                        <div class="col-md-4 col-xl-3">
                            <div class="card mb-3">
                                <div class="card-header text-center">
                                    <h5 class="card-title mb-0">${kursus.judul}</h5>
                                </div>
                                <div class="card-body text-center">
                                    <img src="${kursus.gambar}" alt="${kursus.judul}" class="img-fluid mb-2" width="128" height="128">
                                    <h5 class="card-title mb-0">${kursus.nama_instruktur}</h5>
                                    <div class="text-muted mb-2">${kursus.bidang_keahlian}</div>

                                    <div>
                                        <a class="btn btn-primary btn-sm" href="#">Daftar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });

                $('#container-kursus').html(html);
            },
            error: function() {
                $('#container-kursus').html('<p class="text-danger">Gagal memuat data kursus.</p>');
            }
        });
    });
</script>
