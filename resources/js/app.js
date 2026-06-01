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

window.copyToClipboard = copyToClipboard;
