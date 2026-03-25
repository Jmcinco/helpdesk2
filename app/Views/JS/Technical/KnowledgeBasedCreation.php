<script>
    let allArticles = [];
    let categories = [];
    let currentEditId = null;
    let quillEditors = {}; // Store multiple Quill editors
    let subjectCount = 1; // Track number of subjects

    function stripHtmlTags(html) {
        if (!html) return '';
        const temp = document.createElement('div');
        temp.innerHTML = html;
        return temp.textContent || temp.innerText || '';
    }

    function truncateText(text, maxLength = 100) {
        if (!text) return '';
        const plainText = stripHtmlTags(text);
        if (plainText.length <= maxLength) return plainText;
        return plainText.substring(0, maxLength).trim() + '...';
    }

    document.addEventListener('DOMContentLoaded', function() {
        initializeQuillEditor(0); // Initialize first editor
        loadCategories();
        loadKnowledgeBase();
    });

    function getToolbarOptions() {
        return [
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            [{ 'font': [] }],
            [{ 'size': ['small', false, 'large', 'huge'] }],

            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],

            [{ 'align': [] }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'indent': '-1'}, { 'indent': '+1' }],

            ['blockquote', 'code-block'],
            ['link', 'image', 'video'],

            ['clean']
        ];
    }

    function initializeQuillEditor(index) {
        Quill.register('modules/blotFormatter', QuillBlotFormatter.default);

        const editorId = `#descriptionEditor_${index}`;
        const inputId = `descriptionInput_${index}`;

        const editor = new Quill(editorId, {
            theme: 'snow',
            modules: {
                toolbar: {
                    container: getToolbarOptions(),
                    handlers: {
                        image: function() { imageHandler(index); }
                    }
                },
                blotFormatter: {}
            },
            placeholder: 'Enter the description for this subject...'
        });

        editor.on('text-change', function() {
            const html = editor.root.innerHTML;
            document.getElementById(inputId).value = html;
        });

        quillEditors[index] = editor;
        return editor;
    }

    function imageHandler(editorIndex) {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.click();

        input.onchange = async () => {
            const file = input.files[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                showNotification('Error', 'Please select an image file', 'error');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                showNotification('Error', 'Image size must be less than 5MB', 'error');
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                const editor = quillEditors[editorIndex];
                const range = editor.getSelection(true);
                editor.insertEmbed(range.index, 'image', e.target.result);
                editor.setSelection(range.index + 1);
            };
            reader.readAsDataURL(file);
        };
    }

    function addNewSubject() {
        const container = document.getElementById('subjectsContainer');
        const index = subjectCount;

        const subjectHtml = `
            <div class="subject-item mb-4" data-subject-index="${index}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">Subject ${index + 1} <span class="text-danger">*</span></label>
                    <button type="button" class="btn btn-sm btn-danger remove-subject-btn" onclick="removeSubject(${index})">
                        <i class="bx bx-trash"></i> Remove
                    </button>
                </div>
                <input type="text" class="form-control mb-3 subject-input" id="knowledgeSubjectInput_${index}" name="knowledge_subjects[${index}][subject]" placeholder="Enter the subject or topic" required>

                <label class="form-label">Description <span class="text-danger">*</span></label>
                <div class="description-editor" id="descriptionEditor_${index}" style="min-height: 250px; border: 1px solid #dee2e6; border-radius: 0.375rem;"></div>
                <textarea class="form-control d-none description-input" id="descriptionInput_${index}" name="knowledge_subjects[${index}][description]"></textarea>
                <small class="text-muted">Use the toolbar above to format your text</small>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', subjectHtml);
        initializeQuillEditor(index);
        subjectCount++;
    }

    function removeSubject(index) {
        const subjectItem = document.querySelector(`[data-subject-index="${index}"]`);
        if (subjectItem) {
            // Remove the Quill editor instance
            if (quillEditors[index]) {
                delete quillEditors[index];
            }
            subjectItem.remove();

            // Renumber remaining subjects
            renumberSubjects();
        }
    }

    function renumberSubjects() {
        const subjectItems = document.querySelectorAll('.subject-item');
        subjectItems.forEach((item, idx) => {
            const label = item.querySelector('.form-label');
            if (label) {
                label.innerHTML = `Subject ${idx + 1} <span class="text-danger">*</span>`;
            }
        });
    }

    // Categories are no longer needed since we removed the category dropdown
    async function loadCategories() {
        // This function is no longer used but kept for reference
    }

    async function loadKnowledgeBase() {
        try {
            const response = await fetch('<?= base_url('technical/getAllKnowledgeBase') ?>');
            const data = await response.json();

            if (data.success) {
                allArticles = data.articles;
                displayArticles(allArticles);
            }
        } catch (error) {
            console.error('Error loading knowledge base:', error);
            document.getElementById('kbTableBody').innerHTML = `
                <tr>
                    <td colspan="7" class="empty-state">
                        <i class="bx bx-error"></i>
                        <p>Failed to load knowledge base articles</p>
                    </td>
                </tr>
            `;
        }
    }

    function displayArticles(articles) {
        const tbody = document.getElementById('kbTableBody');

        if (articles.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="empty-state">
                        <i class="bx bx-book"></i>
                        <p>No knowledge base articles found</p>
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = articles.map(article => {
            const kbId = 'KB-' + String(article.knowledge_id).padStart(4, '0');
            const statusClass = getStatusClass(article.status);
            const statusText = getStatusText(article.status);
            const createdDate = new Date(article.created_at).toLocaleDateString();
            const creatorName = `${article.creator_firstName} ${article.creator_lastName}`;

            const canEdit = article.status === 'DRAFT' || article.status === 'REJECTED';
            const canDelete = article.status === 'DRAFT' || article.status === 'REJECTED';
            const isOwner = article.created_by == <?= session()->get('user_id') ?>;

            const descriptionPreview = truncateText(article.description, 100);
            const descriptionFull = stripHtmlTags(article.description);

            return `
                <tr>
                    <td><strong>${kbId}</strong></td>
                    <td class="subject-cell" title="${escapeHtml(article.knowledge_title || '')}">${escapeHtml(article.knowledge_title || 'N/A')}</td>
                    <td class="subject-cell" title="${escapeHtml(article.knowledge_subj || '')}">${escapeHtml(article.knowledge_subj || 'N/A')}</td>
                    <td class="description-cell" title="${escapeHtml(descriptionFull)}">${escapeHtml(descriptionPreview)}</td>
                    <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                    <td>${createdDate}</td>
                    <td>
                        <button class="btn btn-sm btn-info btn-action" onclick="viewArticle(${article.knowledge_id})" title="View">
                            <i class="bx bx-show"></i>
                        </button>
                        ${isOwner && canEdit ? `
                            <button class="btn btn-sm btn-warning btn-action" onclick="editArticle(${article.knowledge_id})" title="Edit">
                                <i class="bx bx-edit"></i>
                            </button>
                        ` : ''}
                        ${isOwner && canDelete ? `
                            <button class="btn btn-sm btn-danger btn-action" onclick="deleteArticle(${article.knowledge_id})" title="Delete">
                                <i class="bx bx-trash"></i>
                            </button>
                        ` : ''}
                    </td>
                </tr>
            `;
        }).join('');
    }

    function getStatusClass(status) {
        const classes = {
            'DRAFT': 'status-draft',
            'PENDING_APPROVAL': 'status-pending',
            'APPROVED': 'status-approved',
            'REJECTED': 'status-rejected',
            'PUBLISHED': 'status-published'
        };
        return classes[status] || 'status-draft';
    }

    function getStatusText(status) {
        const texts = {
            'DRAFT': 'Draft',
            'PENDING_APPROVAL': 'Pending',
            'APPROVED': 'Approved',
            'REJECTED': 'Rejected',
            'PUBLISHED': 'Published'
        };
        return texts[status] || status;
    }

    function filterByStatus() {
        const status = document.getElementById('statusFilter').value;
        const filtered = status ? allArticles.filter(a => a.status === status) : allArticles;
        displayArticles(filtered);
    }

    function openCreateModal() {
        currentEditId = null;
        document.getElementById('kbModalTitle').textContent = 'Create Knowledge Base Article';
        document.getElementById('kbForm').reset();
        document.getElementById('knowledgeId').value = '';
        document.getElementById('rejectionReasonDiv').style.display = 'none';

        // Reset subjects to only show the first one
        const container = document.getElementById('subjectsContainer');
        const firstSubject = container.querySelector('[data-subject-index="0"]');

        // Remove all subjects except the first
        const allSubjects = container.querySelectorAll('.subject-item');
        allSubjects.forEach((item, idx) => {
            if (idx > 0) {
                const index = item.getAttribute('data-subject-index');
                if (quillEditors[index]) {
                    delete quillEditors[index];
                }
                item.remove();
            }
        });

        // Clear the first subject
        if (firstSubject) {
            firstSubject.querySelector('.subject-input').value = '';
            if (quillEditors[0]) {
                quillEditors[0].setContents([]);
                quillEditors[0].root.innerHTML = '';
            }
        }

        subjectCount = 1;

        const modal = new bootstrap.Modal(document.getElementById('kbModal'));
        modal.show();
    }

    function editArticle(id) {
        const article = allArticles.find(a => a.knowledge_id == id);
        if (!article) return;

        currentEditId = id;
        document.getElementById('kbModalTitle').textContent = 'Edit Knowledge Base Article';
        document.getElementById('knowledgeId').value = id;
        document.getElementById('knowledgeTitleInput').value = article.knowledge_title || '';

        // Reset subjects container to show only the first subject
        const container = document.getElementById('subjectsContainer');
        const allSubjects = container.querySelectorAll('.subject-item');

        // Remove all subjects except the first
        allSubjects.forEach((item, idx) => {
            if (idx > 0) {
                const index = item.getAttribute('data-subject-index');
                if (quillEditors[index]) {
                    delete quillEditors[index];
                }
                item.remove();
            }
        });

        subjectCount = 1;

        // Parse the combined description back into subjects
        const parser = new DOMParser();
        const doc = parser.parseFromString(article.description || '', 'text/html');
        const subjectSections = doc.querySelectorAll('.kb-subject-section');

        if (subjectSections.length > 0) {
            // If we have structured subjects, parse them
            subjectSections.forEach((section, index) => {
                const h3 = section.querySelector('h3');
                const subjectText = h3 ? h3.textContent : article.knowledge_subj || '';

                // Get the description content (everything except the h3)
                const descContent = section.innerHTML.replace(/<h3>.*?<\/h3>/, '').trim();

                if (index === 0) {
                    // Update first subject
                    document.getElementById('knowledgeSubjectInput_0').value = subjectText;
                    if (quillEditors[0]) {
                        quillEditors[0].root.innerHTML = descContent;
                        document.getElementById('descriptionInput_0').value = descContent;
                    }
                } else {
                    // Add new subject for additional sections
                    addNewSubject();
                    const newIndex = subjectCount - 1;
                    document.getElementById(`knowledgeSubjectInput_${newIndex}`).value = subjectText;
                    if (quillEditors[newIndex]) {
                        quillEditors[newIndex].root.innerHTML = descContent;
                        document.getElementById(`descriptionInput_${newIndex}`).value = descContent;
                    }
                }
            });
        } else {
            // No structured subjects, use the whole description as one subject
            document.getElementById('knowledgeSubjectInput_0').value = article.knowledge_subj || '';
            if (quillEditors[0]) {
                quillEditors[0].root.innerHTML = article.description || '';
                document.getElementById('descriptionInput_0').value = article.description || '';
            }
        }

        if (article.status === 'REJECTED' && article.rejection_reason) {
            document.getElementById('rejectionReasonDiv').style.display = 'block';
            document.getElementById('rejectionReasonText').textContent = article.rejection_reason;
        } else {
            document.getElementById('rejectionReasonDiv').style.display = 'none';
        }

        const modal = new bootstrap.Modal(document.getElementById('kbModal'));
        modal.show();
    }

    function viewArticle(id) {
        const article = allArticles.find(a => a.knowledge_id == id);
        if (!article) return;

        const kbId = 'KB-' + String(article.knowledge_id).padStart(4, '0');
        const statusClass = getStatusClass(article.status);
        const statusText = getStatusText(article.status);
        const createdDate = new Date(article.created_at).toLocaleString();
        const creatorName = `${article.creator_firstName} ${article.creator_lastName}`;

        let approvalSection = '';
        if (article.approved_by) {
            const approverName = `${article.approver_firstName} ${article.approver_lastName}`;
            const approvalDate = new Date(article.approval_date).toLocaleString();
            approvalSection = `
                <div class="info-row">
                    <div class="info-label">Approved/Rejected By:</div>
                    <div class="info-value">${approverName}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Approval Date:</div>
                    <div class="info-value">${approvalDate}</div>
                </div>
            `;
        }

        let rejectionSection = '';
        if (article.status === 'REJECTED' && article.rejection_reason) {
            rejectionSection = `
                <div class="info-row">
                    <div class="info-label">Rejection Reason:</div>
                    <div class="info-value text-danger">${escapeHtml(article.rejection_reason)}</div>
                </div>
            `;
        }

        const subjectsContainer = document.createElement('div');

        if (article.subjects && article.subjects.length > 0) {
            article.subjects.forEach((subject, index) => {

                const statusClass = getSubjectStatusClass(subject.status);
                const statusText = getSubjectStatusText(subject.status);

                // Create card elements
                const card = document.createElement('div');
                card.className = 'subject-view-card';

                // Create header
                const header = document.createElement('div');
                header.className = 'subject-view-header';

                const title = document.createElement('h4');
                title.className = 'subject-view-title';
                title.textContent = subject.subject_title || 'Untitled';

                const statusBadge = document.createElement('span');
                statusBadge.className = `subject-status-badge ${statusClass}`;
                statusBadge.textContent = statusText;

                header.appendChild(title);
                header.appendChild(statusBadge);

                // Create body
                const body = document.createElement('div');
                body.className = 'subject-view-body';

                const editorDiv = document.createElement('div');
                editorDiv.className = 'ql-editor';
                editorDiv.innerHTML = subject.subject_description || '';
                body.appendChild(editorDiv);

                // Add rejection info if applicable
                if (subject.status === 'REJECTED' && subject.rejection_reason) {
                    const approverName = subject.approver_firstName && subject.approver_lastName
                        ? `${subject.approver_firstName} ${subject.approver_lastName}`
                        : 'Unknown';

                    const rejectionDiv = document.createElement('div');
                    rejectionDiv.className = 'rejection-info mt-3';

                    const rejectionTitle = document.createElement('strong');
                    rejectionTitle.className = 'text-danger';
                    rejectionTitle.textContent = `Rejected by ${approverName}`;

                    const rejectionReason = document.createElement('p');
                    rejectionReason.className = 'text-danger mb-0 mt-1';
                    rejectionReason.textContent = subject.rejection_reason;

                    rejectionDiv.appendChild(rejectionTitle);
                    rejectionDiv.appendChild(rejectionReason);
                    body.appendChild(rejectionDiv);
                }

                card.appendChild(header);
                card.appendChild(body);
                subjectsContainer.appendChild(card);
            });
        } else {
            const noSubjects = document.createElement('p');
            noSubjects.className = 'text-muted';
            noSubjects.textContent = 'No subjects available';
            subjectsContainer.appendChild(noSubjects);
        }

        const viewKbBody = document.getElementById('viewKbBody');
        viewKbBody.innerHTML = `
            <div class="info-row">
                <div class="info-label">Article ID:</div>
                <div class="info-value">${kbId}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value"><span class="status-badge ${statusClass}">${statusText}</span></div>
            </div>
            <div class="info-row">
                <div class="info-label">Title:</div>
                <div class="info-value">${escapeHtml(article.knowledge_title || 'N/A')}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Created By:</div>
                <div class="info-value">${creatorName}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Created Date:</div>
                <div class="info-value">${createdDate}</div>
            </div>
            ${approvalSection}
            <div class="description-section">
                <div class="info-label">Subjects & Descriptions:</div>
                <div id="subjects-container" style="margin-top: 1rem;"></div>
            </div>
        `;

        // Append the subjects container DOM elements
        document.getElementById('subjects-container').appendChild(subjectsContainer);

        const modal = new bootstrap.Modal(document.getElementById('viewKbModal'));
        modal.show();
    }

    function getSubjectStatusClass(status) {
        const statusMap = {
            'DRAFT': 'subject-status-draft',
            'PENDING_APPROVAL': 'subject-status-pending',
            'APPROVED': 'subject-status-approved',
            'REJECTED': 'subject-status-rejected',
            'PUBLISHED': 'subject-status-published'
        };
        return statusMap[status] || 'subject-status-draft';
    }

    function getSubjectStatusText(status) {
        const statusMap = {
            'DRAFT': 'Draft',
            'PENDING_APPROVAL': 'Pending Approval',
            'APPROVED': 'Approved',
            'REJECTED': 'Rejected',
            'PUBLISHED': 'Published'
        };
        return statusMap[status] || status;
    }

    async function saveKnowledgeBase(submitForApproval) {
        try {
            const form = document.getElementById('kbForm');
            if (!form) {
                console.error('Form not found');
                alert('Form not found. Please refresh the page.');
                return;
            }

            // Sync all Quill editors
            Object.keys(quillEditors).forEach(index => {
                const editor = quillEditors[index];
                const html = editor.root.innerHTML;
                document.getElementById(`descriptionInput_${index}`).value = html;
            });

            const knowledgeTitle = document.getElementById('knowledgeTitleInput').value.trim();
            if (!knowledgeTitle) {
                showNotification('Validation Error', 'Please enter a knowledge title.', false);
                return;
            }

            // Validate all subjects
            const subjectItems = document.querySelectorAll('.subject-item');
            let hasError = false;

            subjectItems.forEach((item, idx) => {
                const index = item.getAttribute('data-subject-index');
                const subjectInput = document.getElementById(`knowledgeSubjectInput_${index}`);
                const descriptionInput = document.getElementById(`descriptionInput_${index}`);

                if (!subjectInput.value.trim()) {
                    showNotification('Validation Error', `Please enter a subject for Subject ${idx + 1}.`, false);
                    hasError = true;
                    return;
                }

                const editor = quillEditors[index];
                const descriptionText = editor ? editor.getText().trim() : '';
                if (!descriptionText) {
                    showNotification('Validation Error', `Please enter a description for Subject ${idx + 1}.`, false);
                    hasError = true;
                    return;
                }
            });

            if (hasError) return;

            // Check total content size across all subjects
            let totalSize = 0;
            Object.keys(quillEditors).forEach(index => {
                const descInput = document.getElementById(`descriptionInput_${index}`);
                if (descInput) {
                    totalSize += new Blob([descInput.value]).size;
                }
            });

            const sizeInMB = totalSize / (1024 * 1024);

            if (sizeInMB > 10) {
                showNotification('Content Too Large', `The total content is too large (${sizeInMB.toFixed(2)} MB). Please reduce the content size or remove large images. Maximum allowed: 10 MB`, false);
                return;
            }

            const formData = new FormData(form);
            formData.append('submit_for_approval', submitForApproval);

            const knowledgeId = document.getElementById('knowledgeId').value;
            const url = knowledgeId
                ? '<?= base_url('technical/updateKnowledgeBase') ?>'
                : '<?= base_url('technical/createKnowledgeBase') ?>';

            const response = await fetch(url, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const responseText = await response.text();

            let data;
            try {
                data = JSON.parse(responseText);
            } catch (e) {
                console.error('Failed to parse JSON:', e);
                console.error('Response was:', responseText);
                showNotification('Server Error', 'Invalid response format. Check console for details.', false);
                return;
            }

            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('kbModal')).hide();
                showNotification('Success', data.message, true);
                loadKnowledgeBase();
            } else {
                showNotification('Error', data.message || 'Unknown error occurred', false);
            }
        } catch (error) {
            console.error('Error saving knowledge base:', error);
            showNotification('Save Failed', 'Failed to save knowledge base article. Error: ' + error.message, false);
        }
    }

    async function deleteArticle(id) {
        if (!confirm('Are you sure you want to delete this knowledge base article?')) {
            return;
        }

        try {
            const response = await fetch(`<?= base_url('technical/deleteKnowledgeBase') ?>/${id}`, {
                method: 'DELETE'
            });

            const responseText = await response.text();

            let data;
            try {
                data = JSON.parse(responseText);
            } catch (e) {
                console.error('Failed to parse JSON:', e);
                console.error('Response was:', responseText);
                showNotification('Server Error', 'Invalid response format. Check console for details.', false);
                return;
            }

            if (data.success) {
                showNotification('Article Deleted', data.message, true);
                loadKnowledgeBase();
            } else {
                showNotification('Delete Failed', data.message || 'Unknown error occurred', false);
            }
        } catch (error) {
            console.error('Error deleting knowledge base:', error);
            showNotification('Delete Failed', 'Failed to delete knowledge base article. Error: ' + error.message, false);
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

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
</script>