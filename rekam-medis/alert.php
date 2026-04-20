<script src="/apps/laporan/assets/css/js/sweetalert2.all.min.js"></script>

<script>
function showSwal(icon, title, text, redirect = null) {
    Swal.fire({
        icon: icon,
        title: title,
        text: text
    }).then(() => {
        if (redirect) window.location = redirect;
    });
}
</script>
