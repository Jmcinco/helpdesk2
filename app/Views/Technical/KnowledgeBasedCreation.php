<?= $this->extend('Layouts/Technical/KnowledgeBasedCreation-Layout') ?>
<?= $this->section('content') ?>

<style>
    .kb-header {
        background: white;
        padding: 1.25rem 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.25rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .kb-table-card {
        background: white;
        border-radius: 10px;
        padding: 1rem 1.25rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .table-header h5 {
        margin: 0;
        font-weight: 600;
        color: #333;
    }

    .kb-table {
        width: 100%;
        margin-bottom: 0;
    }

    .kb-table thead th {
        background: #f8f9fa;
        color: #333;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        padding: 0.5rem 0.75rem;
        border: none;
    }

    .kb-table tbody td {
        padding: 0.5rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.875rem;
        line-height: 1.4;
    }

    .kb-table tbody tr:hover {
        background: #f8f9fa;
    }

    .status-badge {
        padding: 0.2rem 0.6rem;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
        white-space: nowrap;
        line-height: 1.3;
    }

    .status-draft {
        background: #e3f2fd;
        color: #1976d2;
    }

    .status-pending {
        background: #fff3e0;
        color: #f57c00;
    }

    .status-approved {
        background: #e8f5e9;
        color: #388e3c;
    }

    .status-rejected {
        background: #ffebee;
        color: #d32f2f;
    }

    .status-published {
        background: #f3e5f5;
        color: #7b1fa2;
    }

    .btn-action {
        padding: 0.35rem 0.65rem;
        font-size: 0.8rem;
        margin: 0 0.15rem;
        line-height: 1.3;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #999;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
    }

    .description-cell {
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .subject-cell {
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-weight: 500;
    }

    /* Subject Items */
    .subject-item {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 1.25rem;
        background: #f8f9fa;
        position: relative;
    }

    .subject-item:not(:last-child) {
        margin-bottom: 1.5rem;
    }

    .remove-subject-btn {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    /* Quill Editor Customization */
    .description-editor {
        background: white;
    }

    .ql-toolbar {
        background: #f8f9fa;
        border-top-left-radius: 0.375rem;
        border-top-right-radius: 0.375rem;
        border: 1px solid #dee2e6;
        border-bottom: none;
    }

    .ql-container {
        border-bottom-left-radius: 0.375rem;
        border-bottom-right-radius: 0.375rem;
        border: 1px solid #dee2e6;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
    }

    .ql-editor {
        min-height: 250px;
        max-height: 400px;
        overflow-y: auto;
    }

    .ql-editor.ql-blank::before {
        color: #999;
        font-style: italic;
    }

    /* View modal styling */
    #viewKbModal .modal-body {
        padding: 1.25rem;
    }

    #viewKbModal .info-row {
        display: flex;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    #viewKbModal .info-row:last-child {
        border-bottom: none;
    }

    #viewKbModal .info-label {
        font-weight: 600;
        color: #495057;
        min-width: 150px;
        flex-shrink: 0;
    }

    #viewKbModal .info-value {
        color: #212529;
        flex: 1;
    }

    #viewKbModal .description-section {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 2px solid #e9ecef;
    }

    #viewKbModal .description-section .info-label {
        margin-bottom: 0.5rem;
    }

    /* View modal description styling */
    #viewKbModal .description-content {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 5px;
        border: 1px solid #dee2e6;
        max-height: 400px;
        overflow-y: auto;
    }

    #viewKbModal .description-content img {
        max-width: 100%;
        height: auto;
        border-radius: 4px;
        margin: 0.5rem 0;
    }

    /* Knowledge Base Subject Sections */
    .kb-subject-section {
        margin-bottom: 2rem;
    }

    .kb-subject-section:last-child {
        margin-bottom: 0;
    }

    .kb-subject-section h3 {
        color: #2c3e50;
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #3498db;
    }

    .kb-subject-section p {
        color: #495057;
        line-height: 1.6;
        margin-bottom: 0.75rem;
    }

    .kb-subject-section ul,
    .kb-subject-section ol {
        margin-left: 1.5rem;
        margin-bottom: 0.75rem;
    }

    .ql-editor p,
    .ql-editor ol,
    .ql-editor ul,
    .ql-editor pre,
    .ql-editor blockquote,
    .ql-editor h1,
    .ql-editor h2,
    .ql-editor h3,
    .ql-editor h4,
    .ql-editor h5,
    .ql-editor h6 {
        margin-bottom: 0.5rem;
    }

    .ql-editor p:last-child,
    .ql-editor ol:last-child,
    .ql-editor ul:last-child {
        margin-bottom: 0;
    }

    .ql-editor ul,
    .ql-editor ol {
        padding-left: 1.5rem;
    }

    /* Subject View Cards */
    .subject-view-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 1rem;
        overflow: hidden;
        background: white;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .subject-view-card:last-child {
        margin-bottom: 0;
    }

    .subject-view-header {
        background: #f8f9fa !important;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: nowrap !important;
    }

    .subject-view-title {
        font-weight: 600;
        font-size: 1.1rem;
        color: #1a202c;
        margin: 0;
        flex: 1;
        padding-right: 1rem;
    }

    .subject-status-badge {
        flex-shrink: 0;
    }

    .subject-view-body {
        padding: 1.5rem;
        background: white;
    }

    .subject-view-body .ql-editor {
        padding: 0;
        font-size: 0.95rem;
        line-height: 1.7;
        color: #374151;
    }

    .subject-view-body .ql-editor p {
        margin-bottom: 1rem;
    }

    .subject-view-body .ql-editor h1,
    .subject-view-body .ql-editor h2,
    .subject-view-body .ql-editor h3,
    .subject-view-body .ql-editor h4 {
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: #1a202c;
    }

    .subject-view-body .ql-editor h1 {
        font-size: 1.75rem;
    }

    .subject-view-body .ql-editor h2 {
        font-size: 1.5rem;
    }

    .subject-view-body .ql-editor h3 {
        font-size: 1.25rem;
    }

    .subject-view-body .ql-editor h4 {
        font-size: 1.1rem;
    }

    .subject-view-body .ql-editor ul,
    .subject-view-body .ql-editor ol {
        margin-bottom: 1rem;
        padding-left: 2rem;
    }

    .subject-view-body .ql-editor li {
        margin-bottom: 0.5rem;
    }

    .subject-view-body .ql-editor strong {
        font-weight: 600;
        color: #1a202c;
    }

    .subject-view-body .ql-editor em {
        font-style: italic;
    }

    .subject-view-body .ql-editor u {
        text-decoration: underline;
    }

    .subject-view-body .ql-editor blockquote {
        border-left: 4px solid #e5e7eb;
        padding-left: 1rem;
        margin: 1rem 0;
        color: #6b7280;
        font-style: italic;
    }

    .subject-view-body .ql-editor pre {
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        padding: 1rem;
        margin: 1rem 0;
        overflow-x: auto;
    }

    .subject-view-body .ql-editor code {
        background: #f3f4f6;
        padding: 0.2rem 0.4rem;
        border-radius: 3px;
        font-family: 'Courier New', monospace;
        font-size: 0.9em;
    }

    .subject-view-body .ql-editor img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 1rem 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .subject-view-body .ql-editor a {
        color: #3b82f6;
        text-decoration: underline;
    }

    .subject-view-body .ql-editor a:hover {
        color: #2563eb;
    }

    .rejection-info {
        padding: 1rem;
        background: #fee2e2;
        border-left: 4px solid #ef4444;
        border-radius: 4px;
    }

    .subject-status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 500;
        white-space: nowrap;
    }

    .subject-status-draft {
        background: #e5e7eb;
        color: #374151;
    }

    .subject-status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .subject-status-approved {
        background: #d1fae5;
        color: #065f46;
    }

    .subject-status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .subject-status-published {
        background: #dbeafe;
        color: #1e40af;
    }

    .rejection-info {
        background: #fee2e2;
        border-left: 4px solid #ef4444;
        padding: 0.75rem;
        margin-top: 0.5rem;
        border-radius: 4px;
    }

    .rejection-info strong {
        color: #991b1b;
    }

    .rejection-info p {
        margin: 0.25rem 0 0 0;
        color: #7f1d1d;
    }
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="kb-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-2"><i class="bx bx-book-open"></i> Knowledge Base Management</h2>
                <p class="text-muted mb-0">Create, edit, and manage knowledge base articles</p>
            </div>
            <button class="btn btn-primary" onclick="openCreateModal()">
                <i class="bx bx-plus-circle"></i> Create New Article
            </button>
        </div>
    </div>

    <!-- Knowledge Base Table -->
    <div class="kb-table-card">
        <div class="table-header">
            <h5><i class="bx bx-list-ul"></i> Knowledge Base Articles</h5>
            <div>
                <select class="form-select form-select-sm" id="statusFilter" onchange="filterByStatus()">
                    <option value="">All Status</option>
                    <option value="DRAFT">Draft</option>
                    <option value="PENDING_APPROVAL">Pending Approval</option>
                    <option value="APPROVED">Approved</option>
                    <option value="REJECTED">Rejected</option>
                    <option value="PUBLISHED">Published</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table kb-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>TITLE</th>
                        <th>SUBJECT</th>
                        <th>DESCRIPTION</th>
                        <th>STATUS</th>
                        <th>CREATED</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="kbTableBody">
                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class="bx bx-loader-alt bx-spin"></i>
                            <p>Loading knowledge base articles...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="kbModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kbModalTitle">Create Knowledge Base Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="kbForm">
                    <input type="hidden" id="knowledgeId" name="knowledge_id">

                    <div class="mb-3">
                        <label for="knowledgeTitleInput" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="knowledgeTitleInput" name="knowledge_title" placeholder="Enter the title of the knowledge article">
                    </div>

                    <!-- Subjects Container -->
                    <div id="subjectsContainer">
                        <!-- First Subject (Always visible) -->
                        <div class="subject-item mb-4" data-subject-index="0">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Subject 1 <span class="text-danger">*</span></label>
                            </div>
                            <input type="text" class="form-control mb-3 subject-input" id="knowledgeSubjectInput_0" name="knowledge_subjects[0][subject]" placeholder="Enter the subject or topic" required>

                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <div class="description-editor" id="descriptionEditor_0" style="min-height: 250px; border: 1px solid #dee2e6; border-radius: 0.375rem;"></div>
                            <textarea class="form-control d-none description-input" id="descriptionInput_0" name="knowledge_subjects[0][description]"></textarea>
                            <small class="text-muted">Use the toolbar above to format your text</small>
                        </div>
                    </div>

                    <!-- Add New Subject Button -->
                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addNewSubject()">
                            <i class="bx bx-plus-circle"></i> Add New Subject
                        </button>
                    </div>

                    <div class="mb-3" id="rejectionReasonDiv" style="display: none;">
                        <div class="alert alert-danger">
                            <strong>Rejection Reason:</strong>
                            <p id="rejectionReasonText" class="mb-0 mt-2"></p>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveKnowledgeBase(false)">
                    <i class="bx bx-save"></i> Save as Draft
                </button>
                <button type="button" class="btn btn-success" onclick="saveKnowledgeBase(true)">
                    <i class="bx bx-check-circle"></i> Submit for Approval
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewKbModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">View Knowledge Base Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewKbBody">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Success/Error Notification Modal -->
<div class="modal fade" id="notificationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" id="notificationModalHeader">
                <h5 class="modal-title" id="notificationModalTitle">
                    <i class="bx" id="notificationModalIcon"></i>
                    <span id="notificationModalTitleText"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="notificationModalMessage" class="mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <?= $this->include('JS/Technical/KnowledgeBasedCreation') ?>
<?= $this->endSection() ?>