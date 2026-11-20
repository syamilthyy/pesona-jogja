import './bootstrap';
import QRCode from 'qrcode';

window.QRCode = QRCode;

window.renderQrCode = function (target, text, options = {}) {
    if (!target || !text) return;
    const opts = {
        width: 220,
        margin: 2,
        errorCorrectionLevel: 'M',
        color: {
            dark: '#000000',
            light: '#FFFFFF'
        },
        ...options
    };

    if (target.tagName && target.tagName.toLowerCase() === 'canvas') {
        QRCode.toCanvas(target, text, opts, function (err) {
            if (err) {
                console.error('Gagal membuat QR Code Canvas:', err);
                QRCode.toString(text, { type: 'svg', ...opts }, function (svgErr, svg) {
                    if (!svgErr && target.parentElement) {
                        target.parentElement.innerHTML = svg;
                    }
                });
            }
        });
    } else {
        QRCode.toString(text, { type: 'svg', ...opts }, function (err, svg) {
            if (err) console.error('Gagal membuat QR Code SVG:', err);
            else target.innerHTML = svg;
        });
    }
};

function initQrCode() {
    const qrisCanvas = document.getElementById('qris-canvas');
    if (qrisCanvas && qrisCanvas.dataset.qrUrl) {
        window.renderQrCode(qrisCanvas, qrisCanvas.dataset.qrUrl);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initQrCode);
} else {
    initQrCode();
}

window.addEventListener('load', initQrCode);
