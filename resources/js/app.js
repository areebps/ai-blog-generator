import Alpine from 'alpinejs';

function copyToClipboard() {
    const content = document.getElementById('postContent').innerText;
    navigator.clipboard.writeText(content).then(() => {
        const btn = document.getElementById('copyBtn');
        btn.innerText = '✅ Copied!';
        btn.classList.remove('bg-gray-700');
        btn.classList.add('bg-green-600');
        setTimeout(() => {
            btn.innerText = '📋 Copy to Clipboard';
            btn.classList.remove('bg-green-600');
            btn.classList.add('bg-gray-700');
        }, 2000);
    });
}

function initGenerateForm() {
    const form = document.getElementById('generateForm');
    if (!form) return; // only runs on pages that have the form

    form.addEventListener('submit', function () {
        const overlay = document.getElementById('loadingOverlay');
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
    });
}

window.copyToClipboard = copyToClipboard;
window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', initGenerateForm);
