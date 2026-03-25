<script>
    let pendingArticles = [];
    let currentArticleId = null;
    let currentSubjectId = null;

    function showNotification(title, message, isSuccess = true) {
        const modal = new bootstrap.Modal(document.getElementById('notificationModal'));
        const header = document.getElementById('notificationModalHeader');
        const icon = document.getElementById('notificationModalIcon');
        const titleText = document.getElementById('notificationModalTitleText');
        const messageEl = document.getElementById('notificationModalMessage');

        if (isSuccess) {
            header.className = 'modal-header bg-success text-white';
            icon.className = 'bx bx-check-circle me-2';
            titleText.textContent = title || 'Success';
        } else {
            header.className = 'modal-header bg-danger text-white';
            icon.className = 'bx bx-error-circle me-2';
            titleText.textContent = title || 'Error';
        }

        messageEl.textContent = message;
        modal.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadPendingArticles();
    });

    async function loadPendingArticles() {
        try {
            const response = await fetch('<?= base_url('head/getPendingKnowledgeBase') ?>');
            const data = await response.json();

            if (data.success) {
                pendingArticles = data.articles;
                displayArticles(pendingArticles);
            } else {
                showError('Failed to load articles');
            }
        } catch (error) {
            console.error('Error loading articles:', error);
            showError('An error occurred while loading articles');
        }
    }

    function displayArticles(articles) {
        const container = document.getElementById('articlesContainer');

        if (articles.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="bx bx-inbox"></i>
                    <h4>No Pending Articles</h4>
                    <p>There are no knowledge base articles pending approval at this time.</p>
                </div>
            `;
            return;
        }

        let html = '';
        articles.forEach(article => {
            const creatorName = `${article.creator_lastName}, ${article.creator_firstName}`;
            const createdAt = new Date(article.created_at).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = article.description;
            const descriptionPreview = tempDiv.textContent.substring(0, 200) + '...';

            // Subject status counts
            const pendingCount = article.pending_count || 0;
            const approvedCount = article.approved_count || 0;
            const rejectedCount = article.rejected_count || 0;
            const totalSubjects = article.total_subjects || 0;

            html += `
                <div class="kb-card">
                    <div class="kb-card-header">
                        <h3 class="kb-card-title">${escapeHtml(article.knowledge_title || 'N/A')}</h3>
                        <div class="kb-card-meta">
                            <div class="kb-card-meta-item">
                                <i class="bx bx-book-bookmark"></i>
                                <span><strong>Total Subjects:</strong> ${totalSubjects}</span>
                            </div>
                            <div class="kb-card-meta-item">
                                <i class="bx bx-user"></i>
                                <span>${escapeHtml(creatorName)}</span>
                            </div>
                            <div class="kb-card-meta-item">
                                <i class="bx bx-calendar"></i>
                                <span>${createdAt}</span>
                            </div>
                        </div>
                        <div class="kb-card-meta mt-2">
                            ${pendingCount > 0 ? `
                            <div class="kb-card-meta-item">
                                <span class="status-badge status-pending">${pendingCount} Pending</span>
                            </div>
                            ` : ''}
                            ${approvedCount > 0 ? `
                            <div class="kb-card-meta-item">
                                <span class="status-badge status-approved">${approvedCount} Approved</span>
                            </div>
                            ` : ''}
                            ${rejectedCount > 0 ? `
                            <div class="kb-card-meta-item">
                                <span class="status-badge status-rejected">${rejectedCount} Rejected</span>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                    <div class="kb-card-body">
                        <div class="kb-description">
                            ${descriptionPreview}
                        </div>
                    </div>
                    <div class="kb-card-footer">
                        <button class="btn btn-view" onclick="viewArticle(${article.knowledge_id})">
                            <i class="bx bx-show"></i> View & Approve Subjects
                        </button>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    function viewArticle(articleId) {
        const article = pendingArticles.find(a => a.knowledge_id == articleId);
        if (!article) return;

        const creatorName = `${article.creator_lastName}, ${article.creator_firstName}`;
        const createdAt = new Date(article.created_at).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

        document.getElementById('modalArticleTitle').textContent = 'Article Details';
        document.getElementById('modalKnowledgeTitle').textContent = article.knowledge_title || 'N/A';
        document.getElementById('modalCreator').textContent = creatorName;
        document.getElementById('modalCreatedAt').textContent = createdAt;

        // Display subjects with individual approval buttons
        displaySubjectsInModal(article.subjects || [], articleId);

        const modal = new bootstrap.Modal(document.getElementById('viewArticleModal'));
        modal.show();
    }

    function displaySubjectsInModal(subjects, articleId) {
        const container = document.getElementById('modalSubjectsList');

        if (!subjects || subjects.length === 0) {
            container.innerHTML = '<p class="text-muted">No subjects available</p>';
            return;
        }

        let html = '';
        subjects.forEach((subject, index) => {
            const statusClass = getStatusClass(subject.status);
            const statusText = getStatusText(subject.status);
            const canApprove = subject.status === 'PENDING_APPROVAL';

            html += `
                <div class="subject-approval-card">
                    <div class="subject-approval-header">
                        <h4 class="subject-approval-title">${escapeHtml(subject.subject_title)}</h4>
                        <span class="subject-status-badge ${statusClass}">${statusText}</span>
                    </div>
                    <div class="subject-approval-body">
                        <div class="ql-editor">${subject.subject_description}</div>
                    </div>
                    ${canApprove ? `
                    <div class="subject-approval-footer">
                        <button class="btn-approve-subject" onclick="approveSubject(${subject.subject_id}, ${articleId}, '${escapeHtml(subject.subject_title)}')">
                            <i class="bx bx-check"></i> Approve
                        </button>
                        <button class="btn-reject-subject" onclick="openRejectSubjectModal(${subject.subject_id}, ${articleId}, '${escapeHtml(subject.subject_title)}')">
                            <i class="bx bx-x"></i> Reject
                        </button>
                    </div>
                    ` : ''}
                </div>
            `;
        });

        container.innerHTML = html;
    }

    function getStatusClass(status) {
        const statusMap = {
            'PENDING_APPROVAL': 'subject-status-pending',
            'APPROVED': 'subject-status-approved',
            'REJECTED': 'subject-status-rejected'
        };
        return statusMap[status] || 'subject-status-pending';
    }

    function getStatusText(status) {
        const statusMap = {
            'PENDING_APPROVAL': 'Pending',
            'APPROVED': 'Approved',
            'REJECTED': 'Rejected',
            'PUBLISHED': 'Published'
        };
        return statusMap[status] || status;
    }

    function approveSubject(subjectId, articleId, subjectTitle) {
        currentSubjectId = subjectId;
        currentArticleId = articleId;
        document.getElementById('approveSubjectTitle').textContent = subjectTitle;
        const modal = new bootstrap.Modal(document.getElementById('approveSubjectModal'));
        modal.show();
    }

    async function confirmApproveSubject() {
        const modal = bootstrap.Modal.getInstance(document.getElementById('approveSubjectModal'));
        modal.hide();

        try {
            const formData = new FormData();
            formData.append('subject_id', currentSubjectId);
            formData.append('knowledge_id', currentArticleId);

            const response = await fetch('<?= base_url('head/approveSubject') ?>', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                showNotification('Subject Approved', data.message, true);
                // Reload articles and wait for completion
                await loadPendingArticles();
                // Small delay to ensure DOM is updated
                setTimeout(() => {
                    // Check if the article still has pending subjects
                    const article = pendingArticles.find(a => a.knowledge_id == currentArticleId);
                    if (article) {
                        // Re-open the modal with updated data only if article still exists
                        viewArticle(currentArticleId);
                    } else {
                        // Close the view modal if it's open since no more pending subjects
                        const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewArticleModal'));
                        if (viewModal) {
                            viewModal.hide();
                        }
                    }
                }, 100);
            } else {
                showNotification('Approval Failed', data.message, false);
            }
        } catch (error) {
            console.error('Error approving subject:', error);
            showNotification('Approval Failed', 'An error occurred while approving the subject', false);
        }
    }

    function openRejectSubjectModal(subjectId, articleId, subjectTitle) {
        currentSubjectId = subjectId;
        currentArticleId = articleId;
        document.getElementById('rejectSubjectTitle').textContent = subjectTitle;
        document.getElementById('rejectionReason').value = '';
        const modal = new bootstrap.Modal(document.getElementById('rejectSubjectModal'));
        modal.show();
    }

    async function confirmRejectSubject() {
        const reason = document.getElementById('rejectionReason').value.trim();

        if (!reason) {
            showNotification('Validation Error', 'Please provide a rejection reason', false);
            return;
        }

        try {
            const formData = new FormData();
            formData.append('subject_id', currentSubjectId);
            formData.append('knowledge_id', currentArticleId);
            formData.append('rejection_reason', reason);

            const response = await fetch('<?= base_url('head/rejectSubject') ?>', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            const modal = bootstrap.Modal.getInstance(document.getElementById('rejectSubjectModal'));
            modal.hide();

            if (data.success) {
                showNotification('Subject Rejected', data.message, true);
                // Reload articles and wait for completion
                await loadPendingArticles();
                // Small delay to ensure DOM is updated
                setTimeout(() => {
                    // Check if the article still has pending subjects
                    const article = pendingArticles.find(a => a.knowledge_id == currentArticleId);
                    if (article) {
                        // Re-open the modal with updated data only if article still exists
                        viewArticle(currentArticleId);
                    } else {
                        // Close the view modal if it's open since no more pending subjects
                        const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewArticleModal'));
                        if (viewModal) {
                            viewModal.hide();
                        }
                    }
                }, 100);
            } else {
                showNotification('Rejection Failed', data.message, false);
            }
        } catch (error) {
            console.error('Error rejecting subject:', error);
            const modal = bootstrap.Modal.getInstance(document.getElementById('rejectSubjectModal'));
            if (modal) modal.hide();
            showNotification('Rejection Failed', 'An error occurred while rejecting the subject', false);
        }
    }

    function showError(message) {
        const container = document.getElementById('articlesContainer');
        container.innerHTML = `
            <div class="empty-state">
                <i class="bx bx-error-circle"></i>
                <h4>Error</h4>
                <p>${escapeHtml(message)}</p>
                <button class="btn btn-primary mt-3" onclick="loadPendingArticles()">
                    <i class="bx bx-refresh"></i> Retry
                </button>
            </div>
        `;
    }

    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text ? text.replace(/[&<>"']/g, m => map[m]) : '';
    }
</script>