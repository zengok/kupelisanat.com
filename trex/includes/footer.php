
</div><!-- /#main-content -->

<!-- ── JS Kütüphaneler ──────────────────────────────────────────── -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

<script>
(function($){
    "use strict";

    /* ── SIDEBAR TOGGLE */
    var $sidebar  = $('#sidebar');
    var $topbar   = $('#topbar');
    var $main     = $('#main-content');
    var collapsed = localStorage.getItem('sidebar_collapsed') === '1';

    function setSidebar(c) {
        collapsed = c;
        $sidebar.toggleClass('collapsed', c);
        $topbar.toggleClass('collapsed', c);
        $main.toggleClass('collapsed', c);
        localStorage.setItem('sidebar_collapsed', c ? '1' : '0');
    }
    setSidebar(collapsed);
    $('#sidebarToggle').on('click', function(){ setSidebar(!collapsed); });

    /* ── DATATABLES */
    if ($('.datatable').length) {
        $('.datatable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json'
            },
            pageLength: 25,
            responsive: true
        });
    }

    /* ── SELECT2 */
    if ($('.select2').length) {
        $('.select2').select2({ theme: 'bootstrap', width: '100%' });
    }

    /* ── SİL onayı */
    $(document).on('click', '.btn-sil', function(e){
        e.preventDefault();
        var url = $(this).attr('href') || $(this).data('url');
        Swal.fire({
            title: 'Emin misiniz?',
            text: 'Bu kaydı silmek istediğinize emin misiniz?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Evet, Sil',
            cancelButtonText: 'Vazgeç'
        }).then(function(r){ if(r.isConfirmed) window.location.href = url; });
    });

    /* ── GÖRSEL ÖNİZLEME */
    $(document).on('change', '.gorsel-input', function(){
        var file  = this.files[0];
        var $prev = $(this).closest('.gorsel-group').find('.gorsel-preview');
        if (file && $prev.length) {
            var reader = new FileReader();
            reader.onload = function(e){ $prev.attr('src', e.target.result).show(); };
            reader.readAsDataURL(file);
        }
    });

    /* ── DURUM TOGGLE (AJAX) */
    $(document).on('click', '.durum-toggle', function(){
        var $btn   = $(this);
        var id     = $btn.data('id');
        var tablo  = $btn.data('tablo');
        $.post('<?= SITE_URL ?>/trex/controller/ajax.php?<?= session_name() ?>=<?= session_id() ?>', {
            islem: 'durum_toggle', id: id, tablo: tablo,
            csrf_token: '<?= csrfToken() ?>'
        }, function(r){
            if (r.success) {
                $btn.toggleClass('badge-aktif', r.durum == 1);
                $btn.toggleClass('badge-pasif', r.durum == 0);
                $btn.text(r.durum == 1 ? 'Aktif' : 'Pasif');
            } else {
                Swal.fire('Hata', r.mesaj || 'Bilinmeyen hata', 'error');
            }
        }, 'json');
    });

    /* ── FLASH AUTO-CLOSE */
    setTimeout(function(){ $('.alert').fadeOut(400); }, 4000);

    /* ── SLUG OTO-OLUŞTUR */
    if ($('#baslik').length && $('#slug').length) {
        var $slug = $('#slug');
        var userEdited = $slug.val() !== '';
        $slug.on('input', function(){ userEdited = true; });
        $('#baslik').on('input', function(){
            if (!userEdited) {
                var s = $(this).val()
                    .replace(/ş/g,'s').replace(/Ş/g,'s')
                    .replace(/ı/g,'i').replace(/İ/g,'i')
                    .replace(/ğ/g,'g').replace(/Ğ/g,'g')
                    .replace(/ü/g,'u').replace(/Ü/g,'u')
                    .replace(/ö/g,'o').replace(/Ö/g,'o')
                    .replace(/ç/g,'c').replace(/Ç/g,'c')
                    .toLowerCase().replace(/[^a-z0-9\s\-]/g,'')
                    .trim().replace(/[\s\-]+/g,'-');
                $slug.val(s);
            }
        });
    }

})(jQuery);
</script>

<?php if (!empty($extra_js)) echo $extra_js; ?>
</body>
</html>
