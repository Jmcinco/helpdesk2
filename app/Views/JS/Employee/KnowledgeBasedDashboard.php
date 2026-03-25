<script>
    let allArticles = [];
    let filteredArticles = [];

    document.addEventListener('DOMContentLoaded', function() {
        loadPublishedArticles();
    });

    async function loadPublishedArticles() {
        try {
            const response = await fetch('<?= base_url('employee/getPublishedKnowledgeBase') ?>');
            const data = await response.json();

            if (data.success) {
                allArticles = data.articles;
                filteredArticles = allArticles;
                displayArticles(filteredArticles);
            } else {
                showError(data.message || 'Failed to load articles');
            }
        } catch (error) {
            console.error('Error loading articles:', error);
            showError('An error occurred while loading articles');
        }
    }

    function displayArticles(articles) {
        const container = document.getElementById('articlesAccordion');

        if (articles.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="bx bx-inbox" style="font-size: 3rem; color: #cbd5e0;"></i>
                    <p class="mt-3 text-muted">No published articles found</p>
                </div>
            `;
            return;
        }

        let html = '<div class="accordion" id="articlesAccordionItems">';

        articles.forEach((article, articleIndex) => {
            const creatorName = `${article.creator_lastName}, ${article.creator_firstName}`;
            const createdDate = new Date(article.created_at).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            // Article header
            html += `
                <div class="card mb-3">
                    <div class="card-header" style="background-color: #fff; color: #000; border-bottom: 2px solid #dee2e6;">
                        <h5 class="mb-0 fw-bold">
                            <i class="bx bx-book-open"></i> ${escapeHtml(article.knowledge_title)}
                        </h5>
                        <small class="text-muted">
                            <i class="bx bx-user"></i> ${escapeHtml(creatorName)} •
                            <i class="bx bx-calendar"></i> ${createdDate}
                        </small>
                    </div>
                    <div class="card-body p-0">
                        <div class="accordion" id="accordion${article.knowledge_id}">
            `;

            // Subjects within the article
            article.subjects.forEach((subject, subjectIndex) => {
                const collapseId = `collapse${article.knowledge_id}_${subject.subject_id}`;
                const publishedDate = new Date(subject.approval_date).toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                html += `
                    <div class="accordion-item" style="background-color: #fff; border-bottom: 1px solid #dee2e6;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#${collapseId}"
                                    aria-expanded="false"
                                    aria-controls="${collapseId}"
                                    style="background-color: #fff; color: #000;">
                                <div class="w-100">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold" style="color: #000;">${escapeHtml(subject.subject_title)}</span>
                                        <small class="text-muted ms-2">
                                            <i class="bx bx-calendar"></i> Published: ${publishedDate}
                                        </small>
                                    </div>
                                </div>
                            </button>
                        </h2>
                        <div id="${collapseId}"
                             class="accordion-collapse collapse"
                             data-bs-parent="#accordion${article.knowledge_id}">
                            <div class="accordion-body" style="background-color: #fff; color: #000;">
                                <div class="article-content">
                                    ${subject.subject_description}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            html += `
                        </div>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        container.innerHTML = html;
    }

    function filterArticles() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();

        if (!searchTerm) {
            filteredArticles = allArticles;
            displayArticles(filteredArticles);
            return;
        }

        filteredArticles = allArticles.filter(article => {
            // Search in article title
            if (article.knowledge_title.toLowerCase().includes(searchTerm)) {
                return true;
            }

            // Search in subjects
            return article.subjects.some(subject =>
                subject.subject_title.toLowerCase().includes(searchTerm) ||
                subject.subject_description.toLowerCase().includes(searchTerm)
            );
        });

        displayArticles(filteredArticles);
    }

    function showError(message) {
        const container = document.getElementById('articlesAccordion');
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="bx bx-error-circle" style="font-size: 4rem; color: #f56565;"></i>
                <h4 class="mt-3 text-danger">Error</h4>
                <p class="text-muted">${escapeHtml(message)}</p>
                <button class="btn btn-primary mt-3" onclick="loadPublishedArticles()">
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