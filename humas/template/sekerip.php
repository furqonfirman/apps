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
<script src="/apps/assets/dist/assets/vendors/js/vendor.bundle.base.js"></script>
<script src="https://cdn.jsdelivr.net/npm/progressbar.js@1.1.0/dist/progressbar.min.js"></script>
<script src="/apps/assets/dist/assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
<script src="/apps/assets/dist/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="/apps/assets/dist/assets/js/off-canvas.js"></script>
<script src="/apps/assets/dist/assets/js/misc.js"></script>
<script src="/apps/assets/dist/assets/js/settings.js"></script>
<script src="/apps/assets/dist/assets/js/todolist.js"></script>
<script src="/apps/assets/dist/assets/js/dashboard.js"></script>
<script src="/apps/humas/template/js/dashboard.js"></script>