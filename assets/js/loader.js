// VeryDerm Loader JS
window.addEventListener('load', function () {
    const loader = document.getElementById('vd-loader');

    if (!loader) return;

    setTimeout(() => {
        loader.classList.add('hidden');
    }, 400); // petite pause élégante
});