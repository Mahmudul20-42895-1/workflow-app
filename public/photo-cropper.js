/**
 * PhotoCropper - Clean circular / rectangular crop modal with zero external dependencies
 */
(function(window) {
    'use strict';

    let overlay = null;
    let canvas = null;
    let ctx = null;
    let currentImage = null;
    let onCropCallback = null;

    let scale = 1;
    let minScale = 0.5;
    let maxScale = 3;
    let originX = 0;
    let originY = 0;
    let isDragging = false;
    let startX = 0;
    let startY = 0;

    const CROP_SIZE = 260; // Size of the crop circle/box

    function ensureStyles() {
        if (document.getElementById('photo-cropper-styles')) return;
        const style = document.createElement('style');
        style.id = 'photo-cropper-styles';
        style.textContent = `
            .pc-overlay {
                position: fixed;
                inset: 0;
                z-index: 99999;
                background: rgba(8, 12, 19, 0.85);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 16px;
                opacity: 0;
                transition: opacity 0.2s ease;
            }
            .pc-overlay.pc-show {
                opacity: 1;
            }
            .pc-modal {
                background: #111827;
                border: 1px solid rgba(255, 255, 255, 0.12);
                border-radius: 24px;
                width: 100%;
                max-width: 440px;
                overflow: hidden;
                box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.7);
                display: flex;
                flex-direction: column;
                transform: scale(0.95);
                transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .pc-overlay.pc-show .pc-modal {
                transform: scale(1);
            }
            .pc-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 18px 22px 14px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .pc-title {
                font-family: system-ui, -apple-system, sans-serif;
                font-size: 16px;
                font-weight: 600;
                color: #f1f5f9;
                margin: 0;
            }
            .pc-close {
                background: none;
                border: none;
                color: #94a3b8;
                font-size: 20px;
                line-height: 1;
                cursor: pointer;
                padding: 4px;
                border-radius: 8px;
                transition: color 0.15s;
            }
            .pc-close:hover {
                color: #fff;
            }
            .pc-body {
                position: relative;
                width: 100%;
                height: 320px;
                background: #090d16;
                overflow: hidden;
                cursor: grab;
                user-select: none;
            }
            .pc-body:active {
                cursor: grabbing;
            }
            .pc-canvas {
                width: 100%;
                height: 100%;
                display: block;
            }
            .pc-crop-mask {
                position: absolute;
                inset: 0;
                pointer-events: none;
            }
            .pc-controls {
                padding: 16px 22px;
                display: flex;
                flex-direction: column;
                gap: 12px;
                background: #111827;
                border-top: 1px solid rgba(255, 255, 255, 0.08);
            }
            .pc-slider-row {
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 13px;
                color: #94a3b8;
            }
            .pc-slider {
                flex: 1;
                accent-color: #F5E498;
                cursor: pointer;
            }
            .pc-footer {
                display: flex;
                justify-content: flex-end;
                gap: 10px;
                padding: 0 22px 18px;
            }
            .pc-btn {
                padding: 9px 18px;
                border-radius: 999px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                border: none;
                transition: transform 0.15s, filter 0.15s;
            }
            .pc-btn:active {
                transform: scale(0.97);
            }
            .pc-btn-cancel {
                background: rgba(255, 255, 255, 0.08);
                color: #cbd5e1;
            }
            .pc-btn-cancel:hover {
                background: rgba(255, 255, 255, 0.14);
                color: #fff;
            }
            .pc-btn-save {
                background: #F5E498;
                color: #111827;
            }
            .pc-btn-save:hover {
                filter: brightness(1.08);
            }
        `;
        document.head.appendChild(style);
    }

    function createModal() {
        ensureStyles();
        if (overlay) return;

        overlay = document.createElement('div');
        overlay.className = 'pc-overlay';
        overlay.innerHTML = `
            <div class="pc-modal" role="dialog" aria-modal="true" aria-labelledby="pcModalTitle">
                <div class="pc-header">
                    <h3 class="pc-title" id="pcModalTitle">Crop Profile Photo</h3>
                    <button class="pc-close" id="pcClose" aria-label="Close">&times;</button>
                </div>
                <div class="pc-body" id="pcBody">
                    <canvas class="pc-canvas" id="pcCanvas"></canvas>
                </div>
                <div class="pc-controls">
                    <div class="pc-slider-row">
                        <span>Zoom</span>
                        <input type="range" class="pc-slider" id="pcZoom" min="0.5" max="3" step="0.01" value="1">
                    </div>
                </div>
                <div class="pc-footer">
                    <button class="pc-btn pc-btn-cancel" id="pcCancel">Cancel</button>
                    <button class="pc-btn pc-btn-save" id="pcSave">Crop & Apply</button>
                </div>
            </div>
        `;

        document.body.appendChild(overlay);

        canvas = document.getElementById('pcCanvas');
        ctx = canvas.getContext('2d');

        // Events
        document.getElementById('pcClose').onclick = close;
        document.getElementById('pcCancel').onclick = close;
        document.getElementById('pcSave').onclick = finishCrop;

        const body = document.getElementById('pcBody');
        body.addEventListener('mousedown', onMouseDown);
        window.addEventListener('mousemove', onMouseMove);
        window.addEventListener('mouseup', onMouseUp);

        // Touch support
        body.addEventListener('touchstart', onTouchStart, { passive: false });
        window.addEventListener('touchmove', onTouchMove, { passive: false });
        window.addEventListener('touchend', onMouseUp);

        const zoomSlider = document.getElementById('pcZoom');
        zoomSlider.addEventListener('input', e => {
            scale = parseFloat(e.target.value);
            draw();
        });

        body.addEventListener('wheel', e => {
            e.preventDefault();
            const delta = e.deltaY < 0 ? 0.08 : -0.08;
            scale = Math.min(maxScale, Math.max(minScale, scale + delta));
            zoomSlider.value = scale;
            draw();
        }, { passive: false });
    }

    function onMouseDown(e) {
        isDragging = true;
        startX = e.clientX - originX;
        startY = e.clientY - originY;
    }

    function onMouseMove(e) {
        if (!isDragging) return;
        originX = e.clientX - startX;
        originY = e.clientY - startY;
        draw();
    }

    function onTouchStart(e) {
        if (e.touches.length === 1) {
            e.preventDefault();
            isDragging = true;
            startX = e.touches[0].clientX - originX;
            startY = e.touches[0].clientY - originY;
        }
    }

    function onTouchMove(e) {
        if (!isDragging || e.touches.length !== 1) return;
        e.preventDefault();
        originX = e.touches[0].clientX - startX;
        originY = e.touches[0].clientY - startY;
        draw();
    }

    function onMouseUp() {
        isDragging = false;
    }

    function draw() {
        if (!canvas || !currentImage) return;

        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width * (window.devicePixelRatio || 1);
        canvas.height = rect.height * (window.devicePixelRatio || 1);

        const w = canvas.width;
        const h = canvas.height;
        const dpr = window.devicePixelRatio || 1;

        ctx.clearRect(0, 0, w, h);

        // Draw image transformed
        ctx.save();
        ctx.translate(w / 2 + originX * dpr, h / 2 + originY * dpr);
        ctx.scale(scale, scale);
        ctx.drawImage(currentImage, -currentImage.width / 2, -currentImage.height / 2);
        ctx.restore();

        // Draw dark translucent mask with circular viewport
        const radius = (CROP_SIZE / 2) * dpr;
        const cx = w / 2;
        const cy = h / 2;

        ctx.save();
        ctx.fillStyle = 'rgba(8, 12, 19, 0.65)';
        ctx.beginPath();
        ctx.rect(0, 0, w, h);
        ctx.arc(cx, cy, radius, 0, Math.PI * 2, true);
        ctx.fill();

        // Circle outline
        ctx.lineWidth = 2 * dpr;
        ctx.strokeStyle = '#F5E498';
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.stroke();
        ctx.restore();
    }

    function finishCrop() {
        if (!currentImage) return;

        const outCanvas = document.createElement('canvas');
        outCanvas.width = 400;
        outCanvas.height = 400;
        const outCtx = outCanvas.getContext('2d');

        const cropRadius = CROP_SIZE / 2;
        // The scale factor between the screen crop circle and output canvas
        const factor = 400 / CROP_SIZE;

        outCtx.save();
        outCtx.translate(200, 200);
        outCtx.scale(scale * factor, scale * factor);
        outCtx.drawImage(
            currentImage,
            -currentImage.width / 2 + (originX * factor) / (scale * factor),
            -currentImage.height / 2 + (originY * factor) / (scale * factor)
        );
        outCtx.restore();

        outCanvas.toBlob(blob => {
            if (onCropCallback && blob) {
                onCropCallback(blob);
            }
            close();
        }, 'image/jpeg', 0.9);
    }

    function close() {
        if (overlay) {
            overlay.classList.remove('pc-show');
            setTimeout(() => {
                if (overlay && overlay.parentNode) {
                    overlay.parentNode.removeChild(overlay);
                    overlay = null;
                }
            }, 200);
        }
    }

    const PhotoCropper = {
        open: function(file, callback) {
            if (!file) return;
            onCropCallback = callback;
            createModal();

            const reader = new FileReader();
            reader.onload = e => {
                const img = new Image();
                img.onload = () => {
                    currentImage = img;
                    // Auto-fit image to crop size
                    const baseDim = Math.min(img.width, img.height);
                    scale = Math.max(0.6, CROP_SIZE / baseDim);
                    minScale = scale * 0.5;
                    maxScale = scale * 3.5;

                    originX = 0;
                    originY = 0;

                    const zoomSlider = document.getElementById('pcZoom');
                    if (zoomSlider) {
                        zoomSlider.min = minScale;
                        zoomSlider.max = maxScale;
                        zoomSlider.value = scale;
                    }

                    setTimeout(() => {
                        overlay.classList.add('pc-show');
                        draw();
                    }, 50);
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        close: close
    };

    window.PhotoCropper = PhotoCropper;

})(window);
