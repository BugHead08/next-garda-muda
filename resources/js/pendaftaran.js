(function () {
    const kategoriSelect = document.getElementById('kategori');
    const anggotaFields = document.querySelectorAll('.js-anggota-field');
    const sponsorFields = document.querySelectorAll('.js-sponsor-field');

    function setGroupState(fields, isActive) {
        fields.forEach(function (el) {
            el.style.display = isActive ? 'flex' : 'none';
            el.querySelectorAll('input, select, textarea').forEach(function (input) {
                input.disabled = !isActive;
                if (input.dataset.wasRequired === undefined) {
                    input.dataset.wasRequired = input.required ? '1' : '0';
                }
                if (input.dataset.wasRequired === '1') {
                    input.required = isActive;
                }
            });
        });
    }

    function toggleFields() {
        if (!kategoriSelect) return;
        const isSponsor = kategoriSelect.value === 'sponsor';

        setGroupState(anggotaFields, !isSponsor);
        setGroupState(sponsorFields, isSponsor);
    }

    if (kategoriSelect) {
        kategoriSelect.addEventListener('change', toggleFields);
        toggleFields();
    }
})();