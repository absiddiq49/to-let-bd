document.addEventListener('submit', function (e) {
    const msg = e.target.dataset.confirm;
    if (msg && !window.confirm(msg)) {
        e.preventDefault();
    }
});

document.addEventListener('change', function (e) {
    if (e.target.id === 'photo') {
        const f = e.target.files[0];
        const img = document.getElementById('photo-preview');
        if (!img) return;
        if (!f) {
            img.hidden = true;
            return;
        }
        if (f.size > 2097152) {
            e.target.value = '';
            img.hidden = true;
            alert('ছবি ২ MB-এর কম হতে হবে।');
            return;
        }
        img.src = URL.createObjectURL(f);
        img.hidden = false;
    }
});
