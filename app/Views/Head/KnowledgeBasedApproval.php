<?= $this->extend('Layouts/Head/KnowledgeBasedApproval-Layout') ?>

<?= $this->section('content') ?>

<style>
    .kb-approval-container {
        padding: 2rem;
    }

    .kb-approval-header {
        background: white;
        color: #2d3748;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        box-shadow: 0 8px 9px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
    }

    .kb-approval-header h2 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: 600;
        color: #1a202c;
    }

    .kb-approval-header h2 i {
        color: #4a5568;
    }

    .kb-approval-header p {
        margin: 0.5rem 0 0 0;
        color: #718096;
    }

    .kb-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .kb-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-color: #cbd5e0;
    }

    .kb-card-header {
        background: #f7fafc;
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .kb-card-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #1a202c;
        margin: 0 0 0.5rem 0;
    }

    .kb-card-meta {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        font-size: 0.9rem;
        color: #718096;
    }

    .kb-card-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .kb-card-meta-item i {
        color: #4a5568;
    }

    .kb-card-body {
        padding: 1.5rem;
    }

    .kb-description {
        color: #4a5568;
        line-height: 1.6;
        max-height: 150px;
        overflow-y: auto;
    }

    .kb-card-footer {
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
    }

    .btn-approve {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-approve:hover {
        background: linear-gradient(135deg, #38a169 0%, #2f855a 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(72, 187, 120, 0.3);
    }

    .btn-reject {
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-reject:hover {
        background: linear-gradient(135deg, #e53e3e 0%, #c53030 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(245, 101, 101, 0.3);
    }

    .btn-view {
        background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-view:hover {
        background: linear-gradient(135deg, #3182ce 0%, #2c5282 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(66, 153, 225, 0.3);
    }

    .status-badge {
        display: inline-block;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        border: 2px solid;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
        border-color: #fbbf24;
    }

    .status-approved {
        background: #d1fae5;
        color: #065f46;
        border-color: #10b981;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
        border-color: #ef4444;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #a0aec0;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state h4 {
        color: #718096;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #a0aec0;
    }

    .loading-spinner {
        text-align: center;
        padding: 3rem;
    }

    .spinner-border {
        width: 3rem;
        height: 3rem;
        border-width: 0.3rem;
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

    /* Subject Approval Cards */
    .subject-approval-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 1rem;
        overflow: hidden;
        background: white;
    }

    .subject-approval-header {
        background: #f8f9fa;
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .subject-approval-title {
        font-weight: 600;
        font-size: 1.1rem;
        color: #1a202c;
        margin: 0;
    }

    .subject-approval-body {
        padding: 1rem;
        background: white;
    }

    .subject-approval-footer {
        padding: 0.75rem 1rem;
        background: #f8f9fa;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
    }

    .subject-status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 500;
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

    .btn-approve-subject {
        background: #10b981;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-approve-subject:hover {
        background: #059669;
    }

    .btn-reject-subject {
        background: #ef4444;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-reject-subject:hover {
        background: #dc2626;
    }

    .btn-approve-subject:disabled,
    .btn-reject-subject:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<div class="kb-approval-container">
    <!-- Header -->
    <div class="kb-approval-header">
        <h2><i class="bx bx-check-shield"></i> Knowledge Base Approval</h2>
        <p>Review and approve knowledge base articles submitted by your team members</p>
    </div>

    <!-- Articles Container -->
    <div id="articlesContainer">
        <div class="loading-spinner">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Loading pending articles...</p>
        </div>
    </div>
</div>

<!-- View Article Modal -->
<div class="modal fade" id="viewArticleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalArticleTitle">Article Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <strong>Title:</strong>
                    <span id="modalKnowledgeTitle" class="ms-2"></span>
                </div>
                <div class="mb-3">
                    <strong>Created By:</strong>
                    <span id="modalCreator" class="ms-2"></span>
                </div>
                <div class="mb-3">
                    <strong>Created At:</strong>
                    <span id="modalCreatedAt" class="ms-2"></span>
                </div>
                <div class="mb-3">
                    <strong>Subjects & Descriptions:</strong>
                    <div id="modalSubjectsList" class="mt-2"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Reject Subject Modal -->
<div class="modal fade" id="rejectSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bx bx-x-circle me-2"></i>
                    Reject Subject
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Subject:</strong> <span id="rejectSubjectTitle"></span></p>
                <p class="mt-3">Please provide a reason for rejecting this subject:</p>
                <textarea class="form-control" id="rejectionReason" rows="4" placeholder="Enter rejection reason..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmRejectSubject()">
                    <i class="bx bx-x"></i> Reject Subject
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Approve Subject Confirmation Modal -->
<div class="modal fade" id="approveSubjectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bx bx-check-circle me-2"></i>
                    Approve Subject
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Subject:</strong> <span id="approveSubjectTitle"></span></p>
                <p class="mt-3 mb-0">Are you sure you want to approve this subject?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="confirmApproveSubject()">
                    <i class="bx bx-check"></i> Approve
                </button>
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
    <?= $this->include('JS/Head/KnowledgeBasedApproval') ?>
<?= $this->endSection() ?>