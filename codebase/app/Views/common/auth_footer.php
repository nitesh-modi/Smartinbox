    <?= view('utils/alert_notification') ?>
    
    <?= csrf_field() ?>
    <script>window.baseurl = '<?= base_url() ?>'</script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script src="<?= base_url() ?>assets/js/custom.js"></script>
    <script src="<?= base_url() ?>assets/js/common.js?v=1"></script>
    </body>
</html>