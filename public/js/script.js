function konfirmasiBeli(id) {
    let konfirmasi = confirm("Yakin ingin membeli game ini?");

    if (konfirmasi) {
        document.getElementById("beli-" + id).submit();
    }
}
