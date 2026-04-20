<script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.10.2/lottie.min.js"></script>

<script>
    document.getElementById("filter_tanggal").addEventListener("change", function() {
        let val = this.value;

        document.getElementById("form-harian").classList.add("d-none");
        document.getElementById("form-bulanan").classList.add("d-none");
        document.getElementById("form-rentang").classList.add("d-none");

        if (val === "harian") {
            document.getElementById("form-harian").classList.remove("d-none");
        } else if (val === "bulanan") {
            document.getElementById("form-bulanan").classList.remove("d-none");
        } else if (val === "rentang") {
            document.getElementById("form-rentang").classList.remove("d-none");
        }
    });

    document.getElementById("filter_tanggal").dispatchEvent(new Event("change"));
    let selectedReport = "";
    let selectedReportName = "";

    document.querySelectorAll('.submenu-item').forEach(item => {
        item.addEventListener('click', function() {
            if (this.getAttribute('data-target') === "#" || !this.getAttribute('data-target')) {
                showSwal('info', 'Mohon Maaf', 'Menu ini masih dalam pengembangan..!!!');
                return;
            }

            selectedReport = this.getAttribute('data-target');

            selectedReportName = this.innerText.replace("➤", "").trim();

            let urlTarget = selectedReport.split('/').pop();

            if (urlTarget === "laporan_ultah_pegawai.php" || selectedReportName === "ULTAH PEGAWAI") {

                window.open(selectedReport, '_blank');

                return;
            }

            let containerFilter = document.getElementById("containerFilter");
            if (containerFilter) {
                containerFilter.classList.remove("d-none");
            }

            document.querySelectorAll('.submenu-item').forEach(i => {
                i.style.background = "none";
                i.style.color = "#ccc";
            });

            this.style.background = "#66FF00";
            this.style.color = "#fff";

            document.getElementById("info-laporan").innerHTML =
                `<strong>${selectedReportName}</strong>`;
        });
    });

    var userLottie = lottie.loadAnimation({
        container: document.getElementById('lottie-user'),
        renderer: 'svg',
        loop: true,
        autoplay: true,
        path: '<?= $lottiePath; ?>'
    });

    var animation = lottie.loadAnimation({
        container: document.getElementById('lottie-container'),
        renderer: 'svg',
        loop: true,
        autoplay: true,
        path: '/apps/laporan/assets/img/meditation.json'
    });

    document.querySelectorAll('.menu-toggle').forEach(btn => {
        btn.addEventListener('click', function() {

            document.querySelectorAll('.sidebar-link').forEach(link => {
                link.classList.remove('active');
            });

            this.classList.add('active');

            let submenu = this.nextElementSibling;
            let arrow = this.querySelector('.arrow-icon');

            if (submenu.style.maxHeight && submenu.style.maxHeight !== "0px") {
                submenu.style.maxHeight = "0";
                arrow.textContent = "❯";
            } else {
                submenu.style.maxHeight = submenu.scrollHeight + "px";
                arrow.textContent = "∨";
            }
        });
    });


    // Modal open
    let targetPage = "";
    document.querySelectorAll('.open-modal').forEach(item => {
        item.addEventListener('click', function() {

            targetPage = this.getAttribute('data-target');

            let jenis = $("#JnsLayanan").val();
            let selectedTmp = $("#TmpLayanan").val();

            loadTempatLayanan(jenis, selectedTmp);

            $('#filterModal').modal('show');
        });
    });

    document.querySelector('button[name="show"]').addEventListener('click', function(e) {
        e.preventDefault();

        if (selectedReport === "" || selectedReport === "#") {
            showSwal('warning', 'oops', 'Silahkan pilih laporan terlebih dahulu!');
            return;
        }

        let form = document.getElementById('filterForm');

        form.action = selectedReport;
        form.target = "_blank";
        form.submit();
    });

    function loadTempatLayanan(jenis, selectedTmp = "all") {
        if (jenis == 0) {
            $("#TmpLayanan").html('<option value="all">Semua</option>');
            return;
        }

        $("#TmpLayanan").html('<option value="all">Memuat...</option>');

        $.ajax({
            url: "get_tempat_layanan.php",
            type: "GET",
            data: {
                jenis: jenis
            },
            dataType: "json",
            success: function(res) {
                let html = '<option value="all">Semua</option>';
                res.forEach(function(row) {
                    let selected = (row.id == selectedTmp) ? 'selected' : '';
                    html += `<option value="${row.id}" ${selected}>${row.nama}</option>`;
                });
                $("#TmpLayanan").html(html);
            },
            error: function() {
                $("#TmpLayanan").html('<option value="all">Gagal memuat</option>');
            }
        });
    }

    $("#JnsLayanan").change(function() {
        loadTempatLayanan($(this).val());
    });
</script>