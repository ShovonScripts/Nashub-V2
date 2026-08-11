import QRCode from 'qrcode';
import html2canvas from 'html2canvas';

document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('qrcode-canvas');
    const urlInput = document.getElementById('card-url-input');
    const nameInput = document.getElementById('card-name-input');
    const nameDisplay = document.getElementById('card-name-display');
    const downloadBtn = document.getElementById('download-btn');

    const originalFullName = nameDisplay ? nameDisplay.textContent : '';

    let qrTimeout;

    function generateQR(url) {
        if (!canvas) return;
        if (!url || !url.trim()) {
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            return;
        }
        let targetUrl = url.trim();
        if (!/^https?:\/\//i.test(targetUrl)) {
            targetUrl = 'https://' + targetUrl;
        }
        QRCode.toCanvas(canvas, targetUrl, {
            width: 140,
            margin: 1,
            color: { dark: '#1a1a2e', light: '#ffffff' },
        });
    }

    if (urlInput && canvas) {
        generateQR(urlInput.value);
        urlInput.addEventListener('input', function () {
            clearTimeout(qrTimeout);
            qrTimeout = setTimeout(function () {
                generateQR(urlInput.value);
            }, 300);
        });
    }

    if (nameInput && nameDisplay) {
        nameInput.addEventListener('input', function () {
            let val = this.value.trim() || originalFullName;

            let shortName = val;
            if (val.length > 20) {
                let parts = val.split(' ');
                shortName = parts[0] + ' ' + parts[parts.length - 1];
            }

            nameDisplay.textContent = shortName;
        });
    }

    if (downloadBtn) {
        downloadBtn.addEventListener('click', function () {
            const card = document.getElementById('business-card');
            if (!card) return;

            const originalText = downloadBtn.innerHTML;
            downloadBtn.innerHTML =
                '<svg class="w-4 h-4 animate-spin inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Generating...';
            downloadBtn.disabled = true;

            html2canvas(card, {
                scale: 3,
                backgroundColor: null,
                useCORS: true,
                logging: false,
            }).then(function (captured) {
                const link = document.createElement('a');
                link.download = 'business-card.png';
                link.href = captured.toDataURL('image/png');
                link.click();
            }).catch(function (err) {
                console.error('html2canvas error:', err);
                alert('Could not generate image. Please try again.');
            }).finally(function () {
                downloadBtn.innerHTML = originalText;
                downloadBtn.disabled = false;
            });
        });
    }
});
