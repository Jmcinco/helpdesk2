<?= $this->extend('Layouts/Employee/KnowledgeBased-Layout') ?>
<?= $this->section('content') ?>

<div class="bg-white border-bottom mb-4">
    <div class="container">
        <div class="text-center py-4">
            <h1 class="fw-bold mb-2" style="color: #000;">Knowledge Base</h1>
            <p class="text-muted mb-0">Find answers to your questions and learn how to use the helpdesk system</p>
        </div>
    </div>
</div>

<div class="container-fluid">
    <!-- Search Bar -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="input-group input-group-lg shadow-sm">
                <span class="input-group-text bg-white border">
                    <i class="bx bx-search text-dark"></i>
                </span>
                <input type="text" class="form-control border" id="searchInput"
                       placeholder="Search articles or subjects..."
                       onkeyup="filterArticles()"
                       style="border-left: none !important;">
            </div>
        </div>
    </div>

    <!-- Articles Container -->
    <div class="row">
        <div class="col-12">
            <div class="articles-accordion-container" id="articlesAccordion">
                <div class="text-center py-5 text-muted">
                    <div class="spinner-border text-dark" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3">Loading knowledge base articles...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links Section -->
    <div class="row mt-5 mb-4">
        <div class="col-12">
            <div class="card border shadow-sm" style="background: #000; color: white; border-radius: 10px;">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="mb-2">
                                <i class="bx bx-help-circle"></i> Can't find what you're looking for?
                            </h4>
                            <p class="mb-0">Our support team is here to help you with any questions or issues.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="<?= base_url('tickets/create') ?>" class="btn btn-light btn-lg">
                                <i class="bx bx-plus-circle"></i> Create a Ticket
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
    }

    .articles-accordion-container {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06);
        border: 1px solid #dee2e6;
    }

    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border: 1px solid #dee2e6 !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06) !important;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.15), 0 4px 6px rgba(0, 0, 0, 0.1) !important;
    }

    .card-header {
        background-color: #fff !important;
        color: #000 !important;
        border-bottom: 2px solid #dee2e6 !important;
        padding: 1.25rem;
    }

    .card-header h5 {
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #000 !important;
    }

    .card-header small {
        color: #6c757d !important;
    }

    .accordion-item {
        border: 1px solid #dee2e6;
        margin-bottom: 0;
        border-radius: 0 !important;
    }

    .accordion-item:first-child {
        border-top: none;
    }

    .accordion-item:last-child {
        border-bottom: none;
    }

    .accordion-button {
        background-color: #fff !important;
        color: #000 !important;
        font-weight: 500;
        padding: 1rem 1.25rem;
        border: none;
    }

    .accordion-button:not(.collapsed) {
        background-color: #fff !important;
        color: #000;
        box-shadow: none;
    }

    .accordion-button:focus {
        box-shadow: none;
        border-color: transparent;
    }

    .accordion-button::after {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
    }

    .accordion-body {
        padding: 1.5rem;
        background-color: #fff !important;
        border-top: 1px solid #dee2e6;
        color: #000 !important;
    }

    .article-content {
        line-height: 1.8;
        color: #000 !important;
    }

    .article-content p {
        margin-bottom: 1rem;
        color: #000 !important;
    }

    .article-content ul,
    .article-content ol {
        margin-bottom: 1rem;
        padding-left: 1.5rem;
    }

    .article-content li {
        margin-bottom: 0.5rem;
        color: #495057;
    }

    .input-group-text {
        border-right: none;
        background-color: white;
    }

    .form-control {
        border-left: none;
    }

    .form-control:focus {
        border-color: #000;
        box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.1);
    }

    .text-muted {
        color: #6c757d !important;
    }

    .fw-bold {
        font-weight: 600 !important;
    }

    .shadow-sm {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06) !important;
    }

    .input-group {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
        border-radius: 8px;
        overflow: hidden;
    }

    .btn-light {
        background-color: white;
        border-color: white;
        color: #000;
        font-weight: 500;
    }

    .btn-light:hover {
        background-color: #f8f9fa;
        border-color: #f8f9fa;
        color: #000;
    }
</style>

<!-- View Subject Modal -->
<div class="modal fade" id="viewSubjectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSubjectTitle">Subject Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <strong>Article:</strong>
                    <span id="modalArticleTitle" class="ms-2"></span>
                </div>
                <div class="mb-3">
                    <strong>Created By:</strong>
                    <span id="modalCreator" class="ms-2"></span>
                </div>
                <div class="mb-3">
                    <strong>Published Date:</strong>
                    <span id="modalPublishedDate" class="ms-2"></span>
                </div>
                <div class="mb-3">
                    <strong>Description:</strong>
                    <div id="modalDescription" class="mt-2 p-3 bg-light rounded" style="max-height: 400px; overflow-y: auto;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->include('JS/Employee/KnowledgeBasedDashboard') ?>
<?= $this->endSection() ?>
