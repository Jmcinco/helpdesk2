<script>
let uploadedPdfFile = null;
let pdfDoc = null;
let signatureImageData = null;
let signatureRotation = 0;
let signatureWidth = 150;
let signatureOpacity = 100;
let signaturePosition = { x: 50, y: 50 };
let isDragging = false;
let isResizing = false;
let dragOffset = { x: 0, y: 0 };

// ── Text Annotation State ────────────────────────────────────────────
let textAnnotations = [];
let draggingAnnotation = null;
let annotationDragOffset = { x: 0, y: 0 };

// ── Render scale tracking ────────────────────────────────────────────
// displayScale  = scale used to fit the PDF into the modal (for preview canvas)
// exportScale   = scale used for the high-res offscreen canvas (for export)
let displayScale = 1;
const EXPORT_MULTIPLIER = 3; // export at 3× display resolution

document.addEventListener('DOMContentLoaded', function () {
    loadChecklists();

    document.getElementById('submitForm').addEventListener('submit', handleSubmit);

    const fileInput = document.querySelector('input[name="checklist_file"]');
    if (fileInput) fileInput.addEventListener('change', handlePdfUpload);

    const signatureInput = document.getElementById('signatureInput');
    if (signatureInput) signatureInput.addEventListener('change', handleSignatureUpload);

    initializeSignatureControls();
    initializeDragAndDrop();
});

// ── Global mouse events ──────────────────────────────────────────────
document.addEventListener('mousemove', function (e) {
    if (draggingAnnotation) {
        const canvas = document.getElementById('pdfCanvas');
        const canvasRect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / canvasRect.width;
        const scaleY = canvas.height / canvasRect.height;

        const screenX = e.clientX - canvasRect.left - annotationDragOffset.x;
        const screenY = e.clientY - canvasRect.top - annotationDragOffset.y;

        draggingAnnotation.x = Math.max(0, screenX * scaleX);
        draggingAnnotation.y = Math.max(0, screenY * scaleY);

        renderAllAnnotations();
    }

    if (isDragging) {
        const canvas     = document.getElementById('pdfCanvas');
        const canvasRect = canvas.getBoundingClientRect();
        const scaleX     = canvas.width  / canvasRect.width;
        const scaleY     = canvas.height / canvasRect.height;

        const screenX = e.clientX - canvasRect.left - dragOffset.x;
        const screenY = e.clientY - canvasRect.top  - dragOffset.y;

        signaturePosition.x = Math.max(0, Math.min(screenX * scaleX, canvas.width  - signatureWidth));
        signaturePosition.y = Math.max(0, Math.min(screenY * scaleY, canvas.height - 50));

        updateSignatureOverlay();
    }

    if (isResizing) {
        const overlay    = document.getElementById('signatureOverlay');
        const rect       = overlay.getBoundingClientRect();
        const canvas     = document.getElementById('pdfCanvas');
        const canvasRect = canvas.getBoundingClientRect();
        const scaleX     = canvas.width / canvasRect.width;
        const screenWidth = e.clientX - rect.left;
        const canvasWidth = screenWidth * scaleX;

        if (canvasWidth > 50 && canvasWidth < canvas.width * 0.8) {
            signatureWidth = canvasWidth;
            document.getElementById('widthSlider').value = Math.round(canvasWidth);
            document.getElementById('widthValue').textContent = Math.round(canvasWidth);
            updateSignatureOverlay();
        }
    }
});

document.addEventListener('mouseup', function () {
    draggingAnnotation = null;
    isDragging = false;
    isResizing = false;
});

// ── Checklist Loader ─────────────────────────────────────────────────
function downloadChecklist(checklistId) {
    const url = `<?= base_url('employee/viewTechnicalSignedPdf') ?>/${checklistId}`;
    const link = document.createElement('a');
    link.href = url;
    link.download = `signed_checklist_${checklistId}.pdf`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

async function loadChecklists() {
    try {
        const response = await fetch('<?= base_url('employee/getPendingCpmChecklists') ?>');
        const data = await response.json();
        if (data.success) {
            displayChecklists(data.checklists);
        } else {
            showError('Failed to load checklists');
        }
    } catch (error) {
        console.error('Error loading checklists:', error);
        showError('Failed to load checklists');
    }
}

function displayChecklists(checklists) {
    const container = document.getElementById('checklistsContainer');

    if (checklists.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="bx bx-info-circle" style="font-size: 4rem; color: #cbd5e0;"></i>
                <h4 class="mt-3">No Checklists Available</h4>
                <p class="text-muted">You don't have any CPM checklists to submit at this time.</p>
            </div>`;
        return;
    }

    let html = '';
    checklists.forEach(checklist => {
        const isSubmitted = parseInt(checklist.is_submitted) === 1;
        const statusBadge = isSubmitted
            ? '<span class="badge-submitted"><i class="bx bx-check-circle"></i> Submitted</span>'
            : '<span class="badge-pending"><i class="bx bx-time-five"></i> Pending Submission</span>';

        html += `
            <div class="checklist-card">
                <div class="checklist-header">
                    <div>
                        <h5 class="mb-1">Checklist #${checklist.checklist_id}</h5>
                        <small class="text-muted">Inspection Date: ${formatDate(checklist.inspection_date)}</small>
                    </div>
                    ${statusBadge}
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Property Number:</span>
                            <span>${escapeHtml(checklist.property_number || 'N/A')}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Serial Number:</span>
                            <span>${escapeHtml(checklist.serial_number || 'N/A')}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Category:</span>
                            <span>${escapeHtml(checklist.category_name || 'N/A')}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Hardware Type:</span>
                            <span>${escapeHtml(checklist.hardware_type || 'N/A')}</span>
                        </div>
                    </div>
                </div>
                ${!isSubmitted ? `
                    <div class="submit-section">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0 fw-semibold">Action Required</p>
                                <small class="text-muted">Download the checklist, sign it, and submit the PDF</small>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary" onclick="downloadChecklist(${checklist.checklist_id})">
                                    <i class="bx bx-download"></i> Download
                                </button>
                                <button class="btn btn-primary" onclick="openSubmitModal(${checklist.checklist_id})">
                                    <i class="bx bx-upload"></i> Submit
                                </button>
                            </div>
                        </div>
                    </div>
                ` : `
                    <div class="submit-section">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="alert alert-success mb-0 flex-grow-1">
                                <i class="bx bx-check-circle"></i> Checklist has been submitted successfully
                                ${checklist.submitted_date ? `<br><small class="text-muted">Submitted on: ${formatDate(checklist.submitted_date)}</small>` : ''}
                            </div>
                            <div class="d-flex gap-2 ms-3">
                                <button class="btn btn-outline-secondary" onclick="viewChecklist(${checklist.checklist_id})">
                                    <i class="bx bx-show"></i> View Checklist
                                </button>
                                ${checklist.submitted_file ? `
                                    <button class="btn btn-primary" onclick="viewSubmittedPdf(${checklist.checklist_id})">
                                        <i class="bx bx-file-blank"></i> View Signed PDF
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `}
            </div>`;
    });

    container.innerHTML = html;
}

// ── Signature Controls ───────────────────────────────────────────────
function initializeSignatureControls() {
    const rotateSlider  = document.getElementById('rotateSlider');
    const widthSlider   = document.getElementById('widthSlider');
    const opacitySlider = document.getElementById('opacitySlider');

    if (rotateSlider) {
        rotateSlider.addEventListener('input', function () {
            signatureRotation = this.value;
            document.getElementById('rotateValue').textContent = this.value;
            updateSignatureOverlay();
        });
    }
    if (widthSlider) {
        widthSlider.addEventListener('input', function () {
            signatureWidth = this.value;
            document.getElementById('widthValue').textContent = this.value;
            updateSignatureOverlay();
        });
    }
    if (opacitySlider) {
        opacitySlider.addEventListener('input', function () {
            signatureOpacity = this.value;
            document.getElementById('opacityValue').textContent = this.value;
            updateSignatureOverlay();
        });
    }
}

function handleSignatureUpload(event) {
    const file = event.target.files[0];
    if (!file) return;

    if (!file.type.startsWith('image/')) {
        alert('Please upload a valid image file');
        event.target.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
        signatureImageData = e.target.result;

        const overlay      = document.getElementById('signatureOverlay');
        const signatureImg = document.getElementById('signatureImage');
        const editor       = document.getElementById('signatureEditor');
        const controls     = document.getElementById('signatureControls');

        if (overlay && signatureImg && editor) {
            signatureImg.src = signatureImageData;
            overlay.style.display  = 'block';
            editor.style.display   = 'block';
            if (controls) controls.style.display = 'block';

            signatureRotation = 0;
            signatureWidth    = 150;
            signatureOpacity  = 100;
            signaturePosition = { x: 50, y: 50 };

            document.getElementById('rotateSlider').value  = 0;
            document.getElementById('widthSlider').value   = 150;
            document.getElementById('opacitySlider').value = 100;
            document.getElementById('rotateValue').textContent  = '0';
            document.getElementById('widthValue').textContent   = '150';
            document.getElementById('opacityValue').textContent = '100';

            updateSignatureOverlay();
        }
    };
    reader.readAsDataURL(file);
}

function updateSignatureOverlay() {
    const overlay = document.getElementById('signatureOverlay');
    const canvas  = document.getElementById('pdfCanvas');
    if (!overlay || !canvas) return;

    const canvasRect = canvas.getBoundingClientRect();
    const scaleX = canvasRect.width  / canvas.width;
    const scaleY = canvasRect.height / canvas.height;

    overlay.style.left      = (signaturePosition.x * scaleX) + 'px';
    overlay.style.top       = (signaturePosition.y * scaleY) + 'px';
    overlay.style.width     = (signatureWidth * scaleX) + 'px';
    overlay.style.opacity   = signatureOpacity / 100;
    overlay.style.transform = `rotate(${signatureRotation}deg)`;
}

function resetSignaturePosition() {
    signaturePosition = { x: 50, y: 50 };
    signatureRotation = 0;
    signatureWidth    = 150;
    signatureOpacity  = 100;

    document.getElementById('rotateSlider').value  = 0;
    document.getElementById('widthSlider').value   = 150;
    document.getElementById('opacitySlider').value = 100;
    document.getElementById('rotateValue').textContent  = '0';
    document.getElementById('widthValue').textContent   = '150';
    document.getElementById('opacityValue').textContent = '100';

    updateSignatureOverlay();
}

function centerSignature() {
    const canvas = document.getElementById('pdfCanvas');
    if (canvas) {
        signaturePosition.x = (canvas.width  - signatureWidth) / 2;
        signaturePosition.y = (canvas.height - signatureWidth) / 2;
        updateSignatureOverlay();
    }
}

function removeSignature() {
    signatureImageData = null;
    const overlay        = document.getElementById('signatureOverlay');
    const editor         = document.getElementById('signatureEditor');
    const controls       = document.getElementById('signatureControls');
    const signatureInput = document.getElementById('signatureInput');

    if (overlay)  overlay.style.display  = 'none';
    if (editor)   editor.style.display   = 'none';
    if (controls) controls.style.display = 'none';
    if (signatureInput) signatureInput.value = '';
}

// ── PDF Upload & Render ──────────────────────────────────────────────
async function handlePdfUpload(event) {
    const file = event.target.files[0];
    if (!file) { hidePdfPreview(); return; }

    if (file.type !== 'application/pdf') {
        alert('Only PDF files are allowed');
        event.target.value = '';
        hidePdfPreview();
        return;
    }

    uploadedPdfFile = file;
    await renderPdfOnCanvas(file);
}

async function renderPdfOnCanvas(file) {
    const previewContainer        = document.getElementById('pdfPreviewContainer');
    const signatureContainer      = document.getElementById('signatureContainer');
    const textAnnotationContainer = document.getElementById('textAnnotationContainer');

    if (!previewContainer || !signatureContainer) return;

    previewContainer.style.display   = 'block';
    signatureContainer.style.display = 'block';
    if (textAnnotationContainer) textAnnotationContainer.style.display = 'block';

    try {
        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const arrayBuffer = await file.arrayBuffer();
        pdfDoc = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;

        await renderPdfPage(1);
    } catch (error) {
        console.error('Error loading PDF:', error);
        alert('Failed to load PDF. Please try again.');
    }
}

async function renderPdfPage(pageNum) {
    try {
        const page   = await pdfDoc.getPage(pageNum);
        const canvas = document.getElementById('pdfCanvas');
        const ctx    = canvas.getContext('2d');

        // Calculate scale to fit modal width
        const modalBody      = document.querySelector('#submitModal .modal-body');
        const containerWidth = modalBody ? modalBody.clientWidth - 32 : 600;
        const naturalViewport = page.getViewport({ scale: 1 });

        displayScale = containerWidth / naturalViewport.width;
        const viewport = page.getViewport({ scale: displayScale });

        // Preview canvas renders at display resolution
        canvas.width        = viewport.width;
        canvas.height       = viewport.height;
        canvas.style.width  = '100%';
        canvas.style.height = 'auto';

        await page.render({ canvasContext: ctx, viewport }).promise;

        if (signatureImageData) updateSignatureOverlay();
        renderAllAnnotations();
    } catch (error) {
        console.error('Error rendering PDF page:', error);
        throw error;
    }
}

function hidePdfPreview() {
    const ids = [
        'pdfPreviewContainer', 'signatureContainer',
        'signatureEditor', 'signatureOverlay',
        'signatureControls', 'textAnnotationContainer'
    ];
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });

    uploadedPdfFile    = null;
    pdfDoc             = null;
    signatureImageData = null;
    textAnnotations    = [];
    displayScale       = 1;

    document.querySelectorAll('.text-annotation-overlay').forEach(el => el.remove());
    const list = document.getElementById('annotationsList');
    if (list) list.innerHTML = '';

    const signatureInput = document.getElementById('signatureInput');
    if (signatureInput) signatureInput.value = '';

    const canvas = document.getElementById('pdfCanvas');
    if (canvas) canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
}

// ── Drag & Drop (Signature) ──────────────────────────────────────────
function initializeDragAndDrop() {
    const overlay = document.getElementById('signatureOverlay');
    if (!overlay) return;

    overlay.addEventListener('mousedown', function (e) {
        if (e.target.classList.contains('resize-handle')) {
            isResizing = true;
        } else {
            isDragging = true;
            const rect   = overlay.getBoundingClientRect();
            dragOffset.x = e.clientX - rect.left;
            dragOffset.y = e.clientY - rect.top;
        }
        e.preventDefault();
    });
}

// ── Text Annotations ─────────────────────────────────────────────────
function addTextAnnotation() {
    const text     = document.getElementById('annotationText').value.trim();
    const fontSize = parseInt(document.getElementById('annotationFontSize').value) || 16;
    const color    = document.getElementById('annotationColor').value;

    if (!text) {
        alert('Please enter some text first.');
        return;
    }

    const canvas = document.getElementById('pdfCanvas');
    if (!canvas || !canvas.width) {
        alert('Please upload a PDF first.');
        return;
    }

    textAnnotations.push({
        id: Date.now(),
        text,
        fontSize,
        color,
        x: canvas.width  / 2 - 60,
        y: 60
    });

    document.getElementById('annotationText').value = '';
    renderAllAnnotations();
    updateAnnotationsList();
}

function renderAllAnnotations() {
    document.querySelectorAll('.text-annotation-overlay').forEach(el => el.remove());

    const canvas          = document.getElementById('pdfCanvas');
    const canvasContainer = document.getElementById('pdfCanvasContainer');
    if (!canvas || !canvasContainer) return;

    const canvasRect = canvas.getBoundingClientRect();
    const scaleX     = canvasRect.width  / canvas.width;
    const scaleY     = canvasRect.height / canvas.height;

    textAnnotations.forEach(annotation => {
        const el = document.createElement('div');
        el.className      = 'text-annotation-overlay';
        el.dataset.id     = annotation.id;
        el.style.left     = (annotation.x * scaleX) + 'px';
        el.style.top      = (annotation.y * scaleY) + 'px';
        el.style.fontSize = (annotation.fontSize * scaleX) + 'px';
        el.style.color    = annotation.color;

        const textSpan = document.createElement('span');
        textSpan.textContent = annotation.text;

        const deleteBtn = document.createElement('span');
        deleteBtn.className = 'annotation-delete-btn';
        deleteBtn.innerHTML = '&times;';
        deleteBtn.title     = 'Remove';
        deleteBtn.addEventListener('mousedown', function (e) {
            e.stopPropagation();
            removeAnnotation(annotation.id);
        });

        el.appendChild(textSpan);
        el.appendChild(deleteBtn);

        el.addEventListener('mousedown', function (e) {
            if (e.target === deleteBtn) return;
            draggingAnnotation = annotation;
            const rect = el.getBoundingClientRect();
            annotationDragOffset.x = e.clientX - rect.left;
            annotationDragOffset.y = e.clientY - rect.top;
            e.preventDefault();
        });

        canvasContainer.appendChild(el);
    });
}

function removeAnnotation(id) {
    textAnnotations = textAnnotations.filter(a => a.id !== id);
    renderAllAnnotations();
    updateAnnotationsList();
}

function updateAnnotationsList() {
    const list = document.getElementById('annotationsList');
    if (!list) return;

    if (textAnnotations.length === 0) {
        list.innerHTML = '';
        return;
    }

    list.innerHTML = `
        <div class="mt-2">
            <small class="fw-semibold text-muted">Added texts (${textAnnotations.length}):</small>
            <div class="d-flex flex-wrap gap-1 mt-1">
                ${textAnnotations.map(a => `
                    <span class="badge d-inline-flex align-items-center gap-1"
                          style="background:#f0f0f0; color:${a.color}; border:1px solid #ddd; font-size:13px; padding:4px 8px;">
                        ${escapeHtml(a.text)}
                        <span onclick="removeAnnotation(${a.id})"
                              style="cursor:pointer; color:red; font-weight:bold; font-size:14px; line-height:1;">
                            &times;
                        </span>
                    </span>
                `).join('')}
            </div>
        </div>`;
}

// ── PDF Generation (high-res offscreen render) ───────────────────────
function openSubmitModal(checklistId) {
    document.getElementById('submit_checklist_id').value = checklistId;
    document.getElementById('submitForm').reset();
    document.getElementById('submit_checklist_id').value = checklistId;
    hidePdfPreview();
    new bootstrap.Modal(document.getElementById('submitModal')).show();
}

async function handleSubmit(e) {
    e.preventDefault();

    const form      = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const fileInput = form.querySelector('input[name="checklist_file"]');

    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Please select a PDF file to upload');
        return;
    }
    if (fileInput.files[0].type !== 'application/pdf') {
        alert('Only PDF files are allowed');
        return;
    }
    if (!signatureImageData) {
        alert('Please upload your signature');
        return;
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';

    try {
        const signedPdfBlob = await generateSignedPdf();

        const formData = new FormData();
        formData.append('checklist_id',   form.querySelector('#submit_checklist_id').value);
        formData.append('checklist_file', signedPdfBlob, 'signed_checklist.pdf');
        formData.append('signature_data', signatureImageData);
        formData.append('remarks',        form.querySelector('textarea[name="remarks"]').value || '');

        const response = await fetch('<?= base_url('employee/submitCpmChecklist') ?>', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('submitModal')).hide();
            loadChecklists();
        } else {
            alert('Error: ' + (data.message || 'Failed to submit checklist'));
        }
    } catch (error) {
        console.error('Error submitting checklist:', error);
        alert('Failed to submit checklist: ' + error.message);
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bx bx-upload"></i> Submit Checklist';
    }
}

async function generateSignedPdf() {
    // ── Step 1: Render the PDF page onto a HIGH-RES offscreen canvas ──
    const page         = await pdfDoc.getPage(1);
    const exportScale  = displayScale * EXPORT_MULTIPLIER;
    const exportViewport = page.getViewport({ scale: exportScale });

    const offscreen = document.createElement('canvas');
    offscreen.width  = exportViewport.width;
    offscreen.height = exportViewport.height;
    const offCtx = offscreen.getContext('2d');

    await page.render({ canvasContext: offCtx, viewport: exportViewport }).promise;

    // ── Step 2: Draw text annotations (scaled up by EXPORT_MULTIPLIER) ──
    textAnnotations.forEach(annotation => {
        offCtx.save();
        const exportFontSize = annotation.fontSize * EXPORT_MULTIPLIER;
        offCtx.font      = `${exportFontSize}px Arial`;
        offCtx.fillStyle = annotation.color;
        offCtx.fillText(
            annotation.text,
            annotation.x * EXPORT_MULTIPLIER,
            annotation.y * EXPORT_MULTIPLIER + exportFontSize
        );
        offCtx.restore();
    });

    // ── Step 3: Draw signature (scaled up by EXPORT_MULTIPLIER) ───────
    return new Promise((resolve, reject) => {
        const finalize = () => {
            // Convert to JPEG at full quality — much sharper than PNG re-encoded by jsPDF
            const imgData = offscreen.toDataURL('image/jpeg', 1.0);

            const { jsPDF } = window.jspdf;

            // Use pt units: 1px at 96dpi = 0.75pt; keeps PDF page same physical size
            const pxToPt   = 72 / 96;
            const pdfWidth  = offscreen.width  * pxToPt;
            const pdfHeight = offscreen.height * pxToPt;

            const pdf = new jsPDF({
                orientation: offscreen.width > offscreen.height ? 'landscape' : 'portrait',
                unit:        'pt',
                format:      [pdfWidth, pdfHeight],
                compress:    false
            });

            pdf.addImage(imgData, 'JPEG', 0, 0, pdfWidth, pdfHeight, undefined, 'FAST');
            resolve(pdf.output('blob'));
        };

        if (signatureImageData) {
            const img  = new Image();
            img.onload = function () {
                offCtx.save();

                const aspectRatio  = img.height / img.width;
                // Scale signature width up by EXPORT_MULTIPLIER to match canvas
                const exportSigW   = signatureWidth   * EXPORT_MULTIPLIER;
                const exportSigH   = exportSigW * aspectRatio;
                const exportSigX   = signaturePosition.x * EXPORT_MULTIPLIER;
                const exportSigY   = signaturePosition.y * EXPORT_MULTIPLIER;

                offCtx.translate(exportSigX + exportSigW / 2, exportSigY + exportSigH / 2);
                offCtx.rotate((signatureRotation * Math.PI) / 180);
                offCtx.globalAlpha = signatureOpacity / 100;
                offCtx.drawImage(img, -exportSigW / 2, -exportSigH / 2, exportSigW, exportSigH);

                offCtx.restore();
                finalize();
            };
            img.onerror = () => reject(new Error('Failed to load signature image'));
            img.src = signatureImageData;
        } else {
            finalize();
        }
    });
}

// ── Utilities ────────────────────────────────────────────────────────
function formatDate(dateString) {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric', month: 'long', day: 'numeric'
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showError(message) {
    document.getElementById('checklistsContainer').innerHTML = `
        <div class="alert alert-danger">
            <i class="bx bx-error-circle"></i> ${message}
        </div>`;
}

function viewChecklist(checklistId) {
    window.open(`<?= base_url('employee/viewCpmChecklist') ?>/${checklistId}`, '_blank');
}

function viewSubmittedPdf(checklistId) {
    window.open(`<?= base_url('employee/viewSubmittedPdf') ?>/${checklistId}`, '_blank');
}
</script>