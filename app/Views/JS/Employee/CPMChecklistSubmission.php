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

document.addEventListener('DOMContentLoaded', function() {
    loadChecklists();

    document.getElementById('submitForm').addEventListener('submit', handleSubmit);

    // Initialize file input listener
    const fileInput = document.querySelector('input[name="checklist_file"]');
    if (fileInput) {
        fileInput.addEventListener('change', handlePdfUpload);
    }

    // Initialize signature upload listener
    const signatureInput = document.getElementById('signatureInput');
    if (signatureInput) {
        signatureInput.addEventListener('change', handleSignatureUpload);
    }

    // Initialize signature controls
    initializeSignatureControls();

    // Initialize drag and drop for signature
    initializeDragAndDrop();
});

function downloadChecklist(checklistId) {
    const url = `<?= base_url('employee/viewCpmChecklist') ?>/${checklistId}`;
    window.open(url, '_blank');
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
            </div>
        `;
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
            </div>
        `;
    });

    container.innerHTML = html;
}

function initializeSignatureControls() {
    const rotateSlider = document.getElementById('rotateSlider');
    const widthSlider = document.getElementById('widthSlider');
    const opacitySlider = document.getElementById('opacitySlider');
    const rotateValue = document.getElementById('rotateValue');
    const widthValue = document.getElementById('widthValue');
    const opacityValue = document.getElementById('opacityValue');

    if (rotateSlider) {
        rotateSlider.addEventListener('input', function() {
            signatureRotation = this.value;
            rotateValue.textContent = this.value;
            updateSignatureOverlay();
        });
    }

    if (widthSlider) {
        widthSlider.addEventListener('input', function() {
            signatureWidth = this.value;
            widthValue.textContent = this.value;
            updateSignatureOverlay();
        });
    }

    if (opacitySlider) {
        opacitySlider.addEventListener('input', function() {
            signatureOpacity = this.value;
            opacityValue.textContent = this.value;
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
    reader.onload = function(e) {
        signatureImageData = e.target.result;

        const overlay = document.getElementById('signatureOverlay');
        const signatureImg = document.getElementById('signatureImage');
        const editor = document.getElementById('signatureEditor');
        const controls = document.getElementById('signatureControls');

        if (overlay && signatureImg && editor) {
            signatureImg.src = signatureImageData;
            overlay.style.display = 'block';
            editor.style.display = 'block';
            if (controls) controls.style.display = 'block';

            // Reset controls
            signatureRotation = 0;
            signatureWidth = 150;
            signatureOpacity = 100;
            signaturePosition = { x: 50, y: 50 };

            document.getElementById('rotateSlider').value = 0;
            document.getElementById('widthSlider').value = 150;
            document.getElementById('opacitySlider').value = 100;
            document.getElementById('rotateValue').textContent = '0';
            document.getElementById('widthValue').textContent = '150';
            document.getElementById('opacityValue').textContent = '100';

            updateSignatureOverlay();
        }
    };
    reader.readAsDataURL(file);
}

function updateSignatureOverlay() {
    const overlay = document.getElementById('signatureOverlay');
    if (!overlay) return;

    overlay.style.left = signaturePosition.x + 'px';
    overlay.style.top = signaturePosition.y + 'px';
    overlay.style.width = signatureWidth + 'px';
    overlay.style.opacity = signatureOpacity / 100;
    overlay.style.transform = `rotate(${signatureRotation}deg)`;
}

function resetSignaturePosition() {
    signaturePosition = { x: 50, y: 50 };
    signatureRotation = 0;
    signatureWidth = 150;
    signatureOpacity = 100;

    document.getElementById('rotateSlider').value = 0;
    document.getElementById('widthSlider').value = 150;
    document.getElementById('opacitySlider').value = 100;
    document.getElementById('rotateValue').textContent = '0';
    document.getElementById('widthValue').textContent = '150';
    document.getElementById('opacityValue').textContent = '100';

    updateSignatureOverlay();
}

function centerSignature() {
    const canvas = document.getElementById('pdfCanvas');
    const overlay = document.getElementById('signatureOverlay');

    if (canvas && overlay) {
        signaturePosition.x = (canvas.width - signatureWidth) / 2;
        signaturePosition.y = (canvas.height - signatureWidth) / 2;
        updateSignatureOverlay();
    }
}

function removeSignature() {
    signatureImageData = null;
    const overlay = document.getElementById('signatureOverlay');
    const editor = document.getElementById('signatureEditor');
    const controls = document.getElementById('signatureControls');
    const signatureInput = document.getElementById('signatureInput');

    if (overlay) overlay.style.display = 'none';
    if (editor) editor.style.display = 'none';
    if (controls) controls.style.display = 'none';
    if (signatureInput) signatureInput.value = '';
}

async function handlePdfUpload(event) {
    const file = event.target.files[0];
    if (!file) {
        hidePdfPreview();
        return;
    }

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
    const previewContainer = document.getElementById('pdfPreviewContainer');
    const signatureContainer = document.getElementById('signatureContainer');

    if (!previewContainer || !signatureContainer) return;

    // Show the containers
    previewContainer.style.display = 'block';
    signatureContainer.style.display = 'block';

    try {
        const arrayBuffer = await file.arrayBuffer();
        const loadingTask = pdfjsLib.getDocument({ data: arrayBuffer });
        pdfDoc = await loadingTask.promise;

        // Render first page
        await renderPdfPage(1);
    } catch (error) {
        console.error('Error loading PDF:', error);
        alert('Failed to load PDF. Please try again.');
    }
}

async function renderPdfPage(pageNum) {
    const page = await pdfDoc.getPage(pageNum);
    const canvas = document.getElementById('pdfCanvas');
    const ctx = canvas.getContext('2d');

    // Set scale for better quality
    const scale = 1.5;
    const viewport = page.getViewport({ scale: scale });

    canvas.width = viewport.width;
    canvas.height = viewport.height;

    const renderContext = {
        canvasContext: ctx,
        viewport: viewport
    };

    await page.render(renderContext).promise;
}

function initializeDragAndDrop() {
    const overlay = document.getElementById('signatureOverlay');

    if (!overlay) return;

    overlay.addEventListener('mousedown', function(e) {
        if (e.target.classList.contains('resize-handle')) {
            isResizing = true;
        } else {
            isDragging = true;
            const rect = overlay.getBoundingClientRect();
            dragOffset.x = e.clientX - rect.left;
            dragOffset.y = e.clientY - rect.top;
        }
        e.preventDefault();
    });

    document.addEventListener('mousemove', function(e) {
        if (isDragging) {
            const container = document.getElementById('pdfCanvasContainer');
            const containerRect = container.getBoundingClientRect();

            signaturePosition.x = e.clientX - containerRect.left - dragOffset.x;
            signaturePosition.y = e.clientY - containerRect.top - dragOffset.y;

            updateSignatureOverlay();
        } else if (isResizing) {
            const overlay = document.getElementById('signatureOverlay');
            const rect = overlay.getBoundingClientRect();

            const newWidth = e.clientX - rect.left;
            if (newWidth > 50 && newWidth < 400) {
                signatureWidth = newWidth;
                document.getElementById('widthSlider').value = newWidth;
                document.getElementById('widthValue').textContent = newWidth;
                updateSignatureOverlay();
            }
        }
    });

    document.addEventListener('mouseup', function() {
        isDragging = false;
        isResizing = false;
    });
}

function hidePdfPreview() {
    const previewContainer = document.getElementById('pdfPreviewContainer');
    const signatureContainer = document.getElementById('signatureContainer');
    const signatureEditor = document.getElementById('signatureEditor');
    const overlay = document.getElementById('signatureOverlay');
    const controls = document.getElementById('signatureControls');

    if (previewContainer) previewContainer.style.display = 'none';
    if (signatureContainer) signatureContainer.style.display = 'none';
    if (signatureEditor) signatureEditor.style.display = 'none';
    if (overlay) overlay.style.display = 'none';
    if (controls) controls.style.display = 'none';

    uploadedPdfFile = null;
    pdfDoc = null;
    signatureImageData = null;

    const signatureInput = document.getElementById('signatureInput');
    if (signatureInput) signatureInput.value = '';

    const canvas = document.getElementById('pdfCanvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
}

function openSubmitModal(checklistId) {
    document.getElementById('submit_checklist_id').value = checklistId;
    document.getElementById('submitForm').reset();
    document.getElementById('submit_checklist_id').value = checklistId;

    // Hide preview and signature areas
    hidePdfPreview();

    const modal = new bootstrap.Modal(document.getElementById('submitModal'));
    modal.show();
}

async function handleSubmit(e) {
    e.preventDefault();

    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');

    // Validate file
    const fileInput = form.querySelector('input[name="checklist_file"]');
    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Please select a PDF file to upload');
        return;
    }

    const file = fileInput.files[0];
    if (file.type !== 'application/pdf') {
        alert('Only PDF files are allowed');
        return;
    }

    // Validate signature
    if (!signatureImageData) {
        alert('Please upload your signature');
        return;
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';

    try {
        // Generate PDF with signature overlay
        const signedPdfBlob = await generateSignedPdf();

        // Create FormData with all the information
        const formData = new FormData();
        formData.append('checklist_id', form.querySelector('#submit_checklist_id').value);
        formData.append('checklist_file', signedPdfBlob, 'signed_checklist.pdf');
        formData.append('signature_data', signatureImageData);
        formData.append('remarks', form.querySelector('textarea[name="remarks"]').value || '');

        const response = await fetch('<?= base_url('employee/submitCpmChecklist') ?>', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('submitModal')).hide();
            loadChecklists(); // Reload the list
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
    return new Promise((resolve, reject) => {
        try {
            // Create a new canvas to combine PDF and signature
            const pdfCanvas = document.getElementById('pdfCanvas');
            const combinedCanvas = document.createElement('canvas');
            const ctx = combinedCanvas.getContext('2d');

            combinedCanvas.width = pdfCanvas.width;
            combinedCanvas.height = pdfCanvas.height;

            // Draw PDF
            ctx.drawImage(pdfCanvas, 0, 0);

            // Draw signature if present
            if (signatureImageData) {
                const img = new Image();
                img.onload = function() {
                    ctx.save();

                    // Calculate signature dimensions
                    const aspectRatio = img.height / img.width;
                    const sigHeight = signatureWidth * aspectRatio;

                    // Move to signature position and apply transformations
                    ctx.translate(
                        signaturePosition.x + signatureWidth / 2,
                        signaturePosition.y + sigHeight / 2
                    );
                    ctx.rotate((signatureRotation * Math.PI) / 180);
                    ctx.globalAlpha = signatureOpacity / 100;

                    // Draw signature
                    ctx.drawImage(
                        img,
                        -signatureWidth / 2,
                        -sigHeight / 2,
                        signatureWidth,
                        sigHeight
                    );

                    ctx.restore();

                    // Convert combined canvas to PDF using jsPDF
                    const imgData = combinedCanvas.toDataURL('image/png');

                    // Create PDF with same dimensions as canvas
                    const { jsPDF } = window.jspdf;
                    const pdf = new jsPDF({
                        orientation: combinedCanvas.width > combinedCanvas.height ? 'landscape' : 'portrait',
                        unit: 'px',
                        format: [combinedCanvas.width, combinedCanvas.height]
                    });

                    pdf.addImage(imgData, 'PNG', 0, 0, combinedCanvas.width, combinedCanvas.height);

                    // Convert PDF to blob
                    const pdfBlob = pdf.output('blob');
                    resolve(pdfBlob);
                };
                img.onerror = function() {
                    reject(new Error('Failed to load signature image'));
                };
                img.src = signatureImageData;
            } else {
                // No signature, just convert PDF canvas to PDF
                const imgData = combinedCanvas.toDataURL('image/png');
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF({
                    orientation: combinedCanvas.width > combinedCanvas.height ? 'landscape' : 'portrait',
                    unit: 'px',
                    format: [combinedCanvas.width, combinedCanvas.height]
                });

                pdf.addImage(imgData, 'PNG', 0, 0, combinedCanvas.width, combinedCanvas.height);
                const pdfBlob = pdf.output('blob');
                resolve(pdfBlob);
            }
        } catch (error) {
            reject(error);
        }
    });
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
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
        </div>
    `;
}

function viewChecklist(checklistId) {
    const url = `<?= base_url('employee/viewCpmChecklist') ?>/${checklistId}`;
    window.open(url, '_blank');
}

function viewSubmittedPdf(checklistId) {
    const url = `<?= base_url('employee/viewSubmittedPdf') ?>/${checklistId}`;
    window.open(url, '_blank');
}
</script>
