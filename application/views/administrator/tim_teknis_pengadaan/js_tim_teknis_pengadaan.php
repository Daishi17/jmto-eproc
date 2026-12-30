<script>
(function ($) {
    'use strict';

    var detailUrl = <?= json_encode(site_url('administrator/Tim_teknis_pengadaan/detail/')); ?>;
    var modalElement = document.getElementById('modalDetailTim');
    var detailModal = modalElement ? new bootstrap.Modal(modalElement) : null;

    function formatRupiah(value) {
        var amount = Number(value || 0);
        return 'Rp ' + amount.toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    $(document).on('click', '.btn-detail-tim', function () {
        var id = $(this).data('id');
        var nama = $(this).data('nama');

        $('#detailNamaTim').text(nama);
        $('#detailTimLoading').removeClass('d-none');
        $('#detailTimContent, #detailTimEmpty, #detailTimError').addClass('d-none');
        $('#detailTimBody').empty();

        if (detailModal) {
            detailModal.show();
        }

        $.ajax({
            url: detailUrl + encodeURIComponent(id),
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                $('#detailTimLoading').addClass('d-none');

                if (!response || response.status !== true) {
                    $('#detailTimError').removeClass('d-none');
                    return;
                }

                if (!response.data || response.data.length === 0) {
                    $('#detailTimEmpty').removeClass('d-none');
                    return;
                }

                var rows = '';
                $.each(response.data, function (index, paket) {
                    rows += '<tr>' +
                        '<td>' + (index + 1) + '</td>' +
                        '<td>' + $('<div>').text(paket.kode_rup || '-').html() + '</td>' +
                        '<td>' + $('<div>').text(paket.nama_rup || '-').html() + '</td>' +
                        '<td>' + $('<div>').text(paket.tahun_rup || '-').html() + '</td>' +
                        '<td class="text-end">' + formatRupiah(paket.total_pagu_rup) + '</td>' +
                        '<td>' + $('<div>').text(paket.role_tim_teknis || '-').html() + '</td>' +
                        '</tr>';
                });

                $('#detailTimBody').html(rows);
                $('#detailTimContent').removeClass('d-none');
            },
            error: function () {
                $('#detailTimLoading').addClass('d-none');
                $('#detailTimError').removeClass('d-none');
            }
        });
    });
})(jQuery);
</script>
