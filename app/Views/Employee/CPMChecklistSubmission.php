<?= $this->extend('Layouts/Employee/CPMChecklistSubmission-Layout') ?>
 
<?= $this->section('content') ?>
 
<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
 
    .checklist-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s, box-shadow 0.2s;
    }
 
    .checklist-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
 
    .checklist-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f0f0f0;
    }
 
    .badge-submitted {
        background-color: #10b981;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
    }
 
    .badge-pending {
        background-color: #f59e0b;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
    }
 
    .info-row {
        margin-bottom: 0.5rem;
    }
 
    .info-label {
        font-weight: 600;
        color: #4a5568;
        min-width: 150px;
        display: inline-block;
    }
 
    .submit-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid #f0f0f0;
    }

    .text-annotation-overlay {
        position: absolute;
        cursor: move;
        user-select: none;
        z-index: 11;
        white-space: nowrap;
        border: 1px dashed #aaa;
        padding: 2px 6px;
        background: rgba(255, 255, 255, 0.4);
        display: flex;
        align-items: center;
        gap: 4px;
        border-radius: 2px;
    }

    .text-annotation-overlay:hover {
        border-color: #007bff;
        background: rgba(255, 255, 255, 0.7);
    }

    .annotation-delete-btn {
        cursor: pointer;
        color: red;
        font-weight: bold;
        font-size: 13px;
        line-height: 1;
        margin-left: 4px;
        padding: 0 2px;
        border-radius: 50%;
    }

    .annotation-delete-btn:hover {
        background: rgba(255, 0, 0, 0.15);
    }
</style>
 
<div class="container-fluid">
    <div class="page-header">
        <h2><i class="bx bx-check-square"></i> CPM Checklist Submission</h2>
        <p class="mb-0">Submit your signed Computer Preventive Maintenance checklists</p>
    </div>
 
    <div class="row">
        <div class="col-12">
            <div id="checklistsContainer">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading checklists...</p>
                </div>
            </div>
        </div>
    </div>
</div>
 
<!-- Submission Modal -->
<div class="modal fade" id="submitModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit Signed Checklist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="submitForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="submit_checklist_id" name="checklist_id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Upload Checklist PDF <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" name="checklist_file" accept="application/pdf" required>
                        <small class="text-muted">Only PDF files are accepted</small>
                    </div>

                    <!-- PDF Preview Section -->
                    <div id="pdfPreviewContainer" style="display: none;" class="mb-3">
                        <label class="form-label fw-semibold">Preview PDF and Attach Signature / Text</label>
                        <div class="border rounded p-2" style="background-color: #f8f9fa;">
                            <div id="pdfCanvasContainer" style="position: relative; background: white; min-height: 600px; overflow: auto;">
                                <canvas id="pdfCanvas" style="display: block; margin: 0 auto;"></canvas>
                                <!-- Signature overlay -->
                                <div id="signatureOverlay" style="display: none; position: absolute; cursor: move; border: 2px dashed #007bff; z-index: 10;">
                                    <img id="signatureImage" src="" alt="Signature" style="width: 100%; height: 100%; pointer-events: none;">
                                    <div class="resize-handle" style="position: absolute; bottom: -5px; right: -5px; width: 10px; height: 10px; background: #007bff; cursor: se-resize; border-radius: 50%;"></div>
                                </div>
                                <!-- Text annotation overlays will be injected here by JS -->
                            </div>
                            <div class="mt-2 text-muted small">
                                <i class="bx bx-info-circle"></i> Upload a signature or add text to place on the PDF. Drag items to reposition them.
                            </div>
                        </div>
                    </div>

                    <!-- Signature Section -->
                    <div id="signatureContainer" style="display: none;" class="mb-3">
                        <label class="form-label fw-semibold">
                            Upload Your Signature <span class="text-danger">*</span>
                        </label>
                        <div class="row g-2 align-items-end">
                            <div class="col-md-8">
                                <input type="file" id="signatureInput" class="form-control" accept="image/*">
                                <small class="text-muted">Upload an image of your signature (PNG, JPG, etc.)</small>
                            </div>
                            <div class="col-md-4" id="signatureControls" style="display: none;">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeSignature()">
                                    <i class="bx bx-trash"></i> Remove Signature
                                </button>
                            </div>
                        </div>

                        <!-- Signature Transformation Controls -->
                        <div id="signatureEditor" style="display: none;" class="mt-3">
                            <div class="border rounded p-3" style="background-color: white;">
                                <h6 class="mb-3">Adjust Signature</h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small">Rotate</label>
                                        <input type="range" class="form-range" id="rotateSlider" min="0" max="360" value="0">
                                        <div class="text-center small"><span id="rotateValue">0</span>°</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Width</label>
                                        <input type="range" class="form-range" id="widthSlider" min="50" max="400" value="150">
                                        <div class="text-center small"><span id="widthValue">150</span>px</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Opacity</label>
                                        <input type="range" class="form-range" id="opacitySlider" min="0" max="100" value="100">
                                        <div class="text-center small"><span id="opacityValue">100</span>%</div>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetSignaturePosition()">
                                        <i class="bx bx-reset"></i> Reset Position
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="centerSignature()">
                                        <i class="bx bx-bullseye"></i> Center
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── Text Annotation Section ── -->
                    <div id="textAnnotationContainer" style="display: none;" class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bx bx-text"></i> Add Text to PDF
                        </label>
                        <div class="border rounded p-3" style="background-color: white;">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label small">Text</label>
                                    <input type="text" id="annotationText" class="form-control" placeholder="Type your text here...">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small">Font Size</label>
                                    <input type="number" id="annotationFontSize" class="form-control" value="16" min="8" max="72">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small">Color</label>
                                    <input type="color" id="annotationColor" class="form-control form-control-color w-100" value="#000000" title="Text color">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">&nbsp;</label>
                                    <button type="button" class="btn btn-primary w-100" onclick="addTextAnnotation()">
                                        <i class="bx bx-plus"></i> Add Text
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted mt-2 d-block">
                                <i class="bx bx-info-circle"></i> Click "Add Text", then drag it on the PDF to reposition. Click <span style="color:red; font-weight:bold;">×</span> on a label to remove it.
                            </small>
                        </div>

                        <!-- Active annotations badge list -->
                        <div id="annotationsList" class="mt-2"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Remarks (Optional)</label>
                        <textarea class="form-control" name="remarks" rows="3" placeholder="Add any remarks or comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-upload"></i> Submit Checklist
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
 
<?= $this->endSection() ?>
 
<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<?= $this->endSection() ?>