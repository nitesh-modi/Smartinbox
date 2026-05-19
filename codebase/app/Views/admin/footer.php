    <?= view('utils/confirm_popup') ?>
    <?= view('utils/alert_notification') ?>
    
    <?= csrf_field() ?>
    <script>window.baseurl = '<?= base_url() ?>'</script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <?php if(isset($pageSpecificJS)) {
        foreach($pageSpecificJS as $jsFile){
          echo strpos($jsFile,'ttps://') > 0 ? '<script src="'.$jsFile.'"></script>' : '<script src="'.base_url().'assets/js/'.$jsFile.'?v='.JS_VRN.'"></script>' ;
        }
    } ?>

    <script src="<?= base_url() ?>assets/js/custom.js"></script>
    <script src="<?= base_url() ?>assets/js/common.js"></script>
  </body>
</html>