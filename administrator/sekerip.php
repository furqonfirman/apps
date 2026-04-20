<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.10.2/lottie.min.js"></script>
<script>
        const lottiePath = "<?= $lottiePath; ?>";
        var userLottie = lottie.loadAnimation({
            container: document.getElementById('lottie-user'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: '<?= $lottiePath; ?>'
        });
    </script>
<script src="../administrator/js/home.js"></script>
<script src="../administrator/js/modul.js"></script>
<script src="../administrator/js/permission.js"></script>
<script src="../administrator/js/menu.js"></script>
<script src="../administrator/js/group_akses.js"></script>
<script src="../administrator/js/hak_akses_group.js"></script>
<script src="../administrator/js/category_message.js"></script>
<script src="../administrator/js/template_message.js"></script>