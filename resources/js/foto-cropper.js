// Modal crop & penyesuaian foto anggota rasio 3:4 (output 300x400 JPEG).
// Dipakai oleh Livewire DaftarAnggota. Semua proses crop terjadi di browser
// sehingga file mentah tidak diunggah ke server.

let state = null;

const FACE_API_URL = 'https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js';
const FACE_MODEL_URL = 'https://justadudewhohacks.github.io/face-api.js/models';
let faceApiPromise = null;

function modalEl() {
    return document.getElementById('fotoCropModal');
}

function canvasEl() {
    return document.getElementById('fotoCropCanvas');
}

function sliderEl() {
    return document.getElementById('fotoCropZoom');
}

function clampState() {
    if (!state) return;

    const scale = state.baseScale * state.zoom;
    const drawW = state.img.naturalWidth * scale;
    const drawH = state.img.naturalHeight * scale;

    state.offsetX = Math.min(0, Math.max(state.vw - drawW, state.offsetX));
    state.offsetY = Math.min(0, Math.max(state.vh - drawH, state.offsetY));
}

function draw() {
    const canvas = canvasEl();
    if (!state || !canvas) return;

    const ctx = canvas.getContext('2d');
    const { vw, vh, dpr, img, baseScale, zoom, offsetX, offsetY } = state;

    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.clearRect(0, 0, vw, vh);
    ctx.fillStyle = '#0f172a';
    ctx.fillRect(0, 0, vw, vh);

    const scale = baseScale * zoom;
    ctx.drawImage(
        img,
        offsetX,
        offsetY,
        img.naturalWidth * scale,
        img.naturalHeight * scale
    );

    // Garis bantu putih putus-putus: tengah vertikal, atas kepala, bawah bahu/dada.
    ctx.save();
    ctx.strokeStyle = 'rgba(255, 255, 255, 0.92)';
    ctx.lineWidth = 1;
    ctx.setLineDash([5, 4]);

    const lines = [
        [[vw / 2, 0], [vw / 2, vh]],
        [[0, vh * 0.16], [vw, vh * 0.16]],
        [[0, vh * 0.78], [vw, vh * 0.78]],
    ];

    lines.forEach(([[x1, y1], [x2, y2]]) => {
        ctx.beginPath();
        ctx.moveTo(x1, y1);
        ctx.lineTo(x2, y2);
        ctx.stroke();
    });
    ctx.restore();
}

function centerImage() {
    if (!state) return;

    const scale = state.baseScale * state.zoom;
    const drawW = state.img.naturalWidth * scale;
    const drawH = state.img.naturalHeight * scale;

    state.offsetX = (state.vw - drawW) / 2;
    state.offsetY = (state.vh - drawH) / 2;
    clampState();
}

function bindCanvas(canvas) {
    canvas.style.touchAction = 'none';
    canvas.style.cursor = 'grab';

    canvas.onpointerdown = (e) => {
        if (!state) return;
        e.preventDefault();
        if (canvas.setPointerCapture) {
            try { canvas.setPointerCapture(e.pointerId); } catch (_) {}
        }
        state.dragging = true;
        state.pointerId = e.pointerId;
        state.lastX = e.clientX;
        state.lastY = e.clientY;
        canvas.style.cursor = 'grabbing';
    };

    canvas.onpointermove = (e) => {
        if (!state || !state.dragging) return;
        e.preventDefault();
        const dx = e.clientX - state.lastX;
        const dy = e.clientY - state.lastY;
        state.lastX = e.clientX;
        state.lastY = e.clientY;
        state.offsetX += dx;
        state.offsetY += dy;
        clampState();
        draw();
    };

    const endDrag = (e) => {
        if (!state) return;
        if (e && state.pointerId !== null && e.pointerId !== state.pointerId) return;
        state.dragging = false;
        state.pointerId = null;
        canvas.style.cursor = 'grab';
    };

    canvas.onpointerup = endDrag;
    canvas.onpointercancel = endDrag;
    canvas.onlostpointercapture = endDrag;

    canvas.onwheel = (e) => {
        if (!state) return;
        e.preventDefault();
        const slider = sliderEl();
        if (!slider) return;
        const next = Math.min(3, Math.max(1, parseFloat(slider.value) + (e.deltaY < 0 ? 0.08 : -0.08)));
        slider.value = next.toFixed(2);
        window.FotoCropper.zoom(next);
    };
}

function setAutoStatus(type, message) {
    const el = document.getElementById('fotoCropAutoStatus');
    if (!el) return;

    const colors = {
        loading: 'text-amber-600 dark:text-amber-400',
        success: 'text-green-600 dark:text-green-400',
        neutral: 'text-gray-500 dark:text-gray-400',
    };

    el.className = 'text-center text-xs font-medium ' + (colors[type] || colors.neutral);
    el.textContent = message;
}

function hideAutoStatus() {
    const el = document.getElementById('fotoCropAutoStatus');
    if (el) {
        el.className = 'hidden text-center text-xs font-medium text-gray-500 dark:text-gray-400 text-green-600 dark:text-green-400 text-amber-600 dark:text-amber-400';
        el.textContent = '';
    }
}

function loadFaceModels() {
    return new Promise((resolve, reject) => {
        if (!window.faceapi) {
            reject(new Error('face-api tidak tersedia'));
            return;
        }

        if (window.faceapi.nets.tinyFaceDetector.isLoaded) {
            resolve();
            return;
        }

        window.faceapi.nets.tinyFaceDetector
            .loadFromUri(FACE_MODEL_URL)
            .then(resolve)
            .catch(reject);
    });
}

function ensureFaceApi() {
    if (window.faceapi && window.faceapi.nets?.tinyFaceDetector?.isLoaded) {
        return Promise.resolve();
    }

    if (!faceApiPromise) {
        faceApiPromise = new Promise((resolve, reject) => {
            if (window.faceapi) {
                loadFaceModels().then(resolve).catch(reject);
                return;
            }

            const script = document.createElement('script');
            script.src = FACE_API_URL;
            script.async = true;
            script.crossOrigin = 'anonymous';
            script.onload = () => {
                loadFaceModels().then(resolve).catch((err) => {
                    faceApiPromise = null;
                    reject(err);
                });
            };
            script.onerror = () => {
                faceApiPromise = null;
                reject(new Error('Gagal memuat face-api.js'));
            };
            document.head.appendChild(script);
        });
    }

    return faceApiPromise;
}

function applyAutoFallback() {
    if (!state) return;

    state.zoom = 1.12;
    const scale = state.baseScale * state.zoom;
    const drawW = state.img.naturalWidth * scale;
    const drawH = state.img.naturalHeight * scale;

    state.offsetX = (state.vw - drawW) / 2;
    state.offsetY = (state.vh - drawH) * 0.25;
    clampState();

    const slider = sliderEl();
    if (slider) slider.value = state.zoom.toFixed(2);
    draw();
}

function applyDetectedFace(box) {
    if (!state || !box) return;

    const targetFaceHeight = state.vh * 0.44;
    const desiredZoom = (targetFaceHeight / Math.max(1, box.height)) / state.baseScale;
    const zoom = Math.min(3, Math.max(1, desiredZoom));

    state.zoom = zoom;
    const scale = state.baseScale * zoom;

    const faceCenterX = box.x + box.width / 2;
    // Perkiraan garis mata sekitar 32% dari atas kotak wajah; mata di ~39% bingkai.
    const eyeLineY = box.y + box.height * 0.32;

    state.offsetX = state.vw / 2 - faceCenterX * scale;
    state.offsetY = state.vh * 0.39 - eyeLineY * scale;
    clampState();

    const slider = sliderEl();
    if (slider) slider.value = zoom.toFixed(2);
    draw();
}

function openWithImage(img) {
    const modal = modalEl();
    const canvas = canvasEl();
    const viewport = document.getElementById('fotoCropViewport');
    if (!modal || !canvas || !viewport) return;

    const previousOverflow = document.body.style.overflow;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    hideAutoStatus();

    const vw = viewport.clientWidth || 260;
    const vh = viewport.clientHeight || Math.round((vw * 4) / 3);
    const dpr = Math.min(window.devicePixelRatio || 1, 2);

    canvas.width = Math.round(vw * dpr);
    canvas.height = Math.round(vh * dpr);

    state = {
        img,
        vw,
        vh,
        dpr,
        baseScale: Math.max(vw / img.naturalWidth, vh / img.naturalHeight),
        zoom: 1,
        offsetX: 0,
        offsetY: 0,
        dragging: false,
        pointerId: null,
        lastX: 0,
        lastY: 0,
        previousOverflow,
    };

    const slider = sliderEl();
    if (slider) slider.value = '1';

    centerImage();
    bindCanvas(canvas);
    draw();
}

window.FotoCropper = {
    pick(input) {
        const file = input && input.files && input.files[0];
        if (input) input.value = '';
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            if (window.showToast) window.showToast('Gagal', 'File harus berupa gambar PNG atau JPG.', 'error');
            else window.alert('File harus berupa gambar PNG atau JPG.');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            if (window.showToast) window.showToast('Gagal', 'Ukuran foto maksimal 2MB.', 'error');
            else window.alert('Ukuran foto maksimal 2MB.');
            return;
        }

        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            URL.revokeObjectURL(url);
            openWithImage(img);
        };
        img.onerror = () => {
            URL.revokeObjectURL(url);
            if (window.showToast) window.showToast('Gagal', 'Foto tidak dapat dibaca.', 'error');
            else window.alert('Foto tidak dapat dibaca.');
        };
        img.src = url;
    },

    zoom(value) {
        if (!state) return;

        const nextZoom = Math.min(3, Math.max(1, parseFloat(value) || 1));
        const oldScale = state.baseScale * state.zoom;
        const newScale = state.baseScale * nextZoom;

        const cx = state.vw / 2;
        const cy = state.vh / 2;
        const imageCenterX = (cx - state.offsetX) / oldScale;
        const imageCenterY = (cy - state.offsetY) / oldScale;

        state.zoom = nextZoom;
        state.offsetX = cx - imageCenterX * newScale;
        state.offsetY = cy - imageCenterY * newScale;
        clampState();
        draw();
    },

    reset() {
        if (!state) return;
        const slider = sliderEl();
        if (slider) slider.value = '1';
        state.zoom = 1;
        centerImage();
        hideAutoStatus();
        draw();
    },

    async autoPosition() {
        if (!state) return;

        const btn = document.getElementById('fotoCropAuto');
        if (btn) btn.disabled = true;
        setAutoStatus('loading', 'Mendeteksi posisi wajah...');

        try {
            await ensureFaceApi();

            const options = new window.faceapi.TinyFaceDetectorOptions({
                inputSize: 416,
                scoreThreshold: 0.5,
            });
            const detections = await window.faceapi.detectAllFaces(state.img, options);

            if (!detections || detections.length === 0) {
                applyAutoFallback();
                setAutoStatus('neutral', 'Wajah tidak terdeteksi. Posisi dipusatkan, silakan geser atau perbesar manual.');
                return;
            }

            const best = detections.reduce((largest, item) => {
                const box = item.box;
                const area = box.width * box.height;
                return !largest || area > largest.area ? { item, area } : largest;
            }, null).item;

            applyDetectedFace(best.box);
            setAutoStatus('success', 'Posisi wajah berhasil disesuaikan otomatis. Geser atau perbesar jika perlu.');
        } catch (err) {
            applyAutoFallback();
            setAutoStatus('neutral', 'Deteksi wajah tidak tersedia. Posisi dipusatkan, silakan geser atau perbesar manual.');
        } finally {
            if (btn) btn.disabled = false;
        }
    },

    apply() {
        if (!state) return;

        const btn = document.getElementById('fotoCropApply');
        if (btn) {
            btn.disabled = true;
            btn.dataset.originalText = btn.textContent;
            btn.textContent = 'Menyimpan...';
        }

        const out = document.createElement('canvas');
        out.width = 300;
        out.height = 400;
        const ctx = out.getContext('2d');

        ctx.fillStyle = '#0f172a';
        ctx.fillRect(0, 0, 300, 400);

        const sx = 300 / state.vw;
        const sy = 400 / state.vh;
        const scale = state.baseScale * state.zoom;

        ctx.drawImage(
            state.img,
            state.offsetX * sx,
            state.offsetY * sy,
            state.img.naturalWidth * scale * sx,
            state.img.naturalHeight * scale * sy
        );

        const dataUri = out.toDataURL('image/jpeg', 0.82);

        const modal = modalEl();
        const root = modal ? modal.closest('[wire\\:id]') : null;
        const componentId = root ? root.getAttribute('wire:id') : null;

        const finish = () => {
            if (btn) {
                btn.disabled = false;
                btn.textContent = btn.dataset.originalText || 'Terapkan Foto';
            }
            window.FotoCropper.close();
        };

        if (window.Livewire) {
            const wire = componentId ? window.Livewire.find(componentId) : window.Livewire.first();
            if (wire && typeof wire.set === 'function') {
                Promise.resolve(wire.set('foto_cropped_base64', dataUri))
                    .then(finish)
                    .catch(finish);
                return;
            }
        }

        finish();
    },

    close() {
        const modal = modalEl();
        if (modal) modal.style.display = 'none';
        if (state) {
            document.body.style.overflow = state.previousOverflow || '';
        }
        state = null;
    },
};

document.addEventListener('keydown', (e) => {
    const modal = modalEl();
    if (e.key === 'Escape' && state && modal && modal.style.display !== 'none') {
        window.FotoCropper.close();
    }
});
