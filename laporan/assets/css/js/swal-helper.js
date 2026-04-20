function showSwal(type, title, text, redirectUrl = null) {
    Swal.fire({
        icon: type,       
        title: title,
        text: text,
        confirmButtonText: 'OK'
    }).then((result) => {
        if (result.isConfirmed && redirectUrl) {
            window.location = redirectUrl;
        }
    });
}
