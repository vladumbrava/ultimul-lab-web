<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>News</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="dashboard-header">
        <h1>News</h1>
        <a href="/login.php" class="btn btn-secondary">Editor Login</a>
    </div>

    <!-- Filters -->
    <div class="filters">
        <div class="filter-group">
            <label for="category">Category</label>
            <select id="category">
                <option value="">All categories</option>
                <option value="politics">Politics</option>
                <option value="society">Society</option>
                <option value="health">Health</option>
                <option value="technology">Technology</option>
                <option value="sports">Sports</option>
                <option value="culture">Culture</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="date_from">From</label>
            <input type="date" id="date_from">
        </div>

        <div class="filter-group">
            <label for="date_to">To</label>
            <input type="date" id="date_to">
        </div>

        <button class="btn" onclick="applyFilters()">Apply</button>
        <button class="btn btn-secondary" onclick="resetFilters()">Reset</button>
    </div>

    <!-- Active filter display -->
    <p id="active-filter" class="active-filter"></p>
    <p id="previous-filter" class="active-filter"></p>

    <!-- News list -->
    <div id="news-list">
        <p>Loading...</p>
    </div>
</div>

<script>
    let previousFilter = null;
    let currentFilter  = null;

    document.addEventListener('DOMContentLoaded', () => fetchNews());

    function applyFilters() {
        const category  = document.getElementById('category').value;
        const date_from = document.getElementById('date_from').value;
        const date_to   = document.getElementById('date_to').value;

        if (date_from && date_to && date_from > date_to) {
            alert("'From' date cannot be later than 'To' date.");
            return;
        }

        // Save current as previous before overwriting
        previousFilter = currentFilter;
        currentFilter  = { category, date_from, date_to };

        fetchNews(category, date_from, date_to);
        updateFilterLabels();
    }

    function resetFilters() {
        document.getElementById('category').value  = '';
        document.getElementById('date_from').value = '';
        document.getElementById('date_to').value   = '';

        previousFilter = currentFilter;
        currentFilter  = null;

        fetchNews();
        updateFilterLabels();
    }

    function fetchNews(category = '', date_from = '', date_to = '') {
        const params = new URLSearchParams();
        if (category)  params.append('category', category);
        if (date_from) params.append('date_from', date_from);
        if (date_to)   params.append('date_to', date_to);

        fetch(`/api/get_news.php?${params.toString()}`)
            .then(res => res.json())
            .then(data => renderNews(data))
            .catch(() => {
                document.getElementById('news-list').innerHTML =
                    '<p class="error">Failed to load news.</p>';
            });
    }

    function renderNews(newsList) {
        const container = document.getElementById('news-list');

        if (newsList.length === 0) {
            container.innerHTML = '<p>No news found.</p>';
            return;
        }

        container.innerHTML = newsList.map(news => `
            <div class="news-card">
                <div class="news-meta">
                    <span class="news-category ${escapeHtml(news.category)}">${escapeHtml(news.category)}</span>
                    <span class="news-date">${escapeHtml(news.created_at)}</span>
                </div>
                <h3>${escapeHtml(news.title)}</h3>
                <p class="news-producer">By ${escapeHtml(news.producer)}</p>
                <p>${escapeHtml(news.body)}</p>
            </div>
        `).join('');
    }

    function updateFilterLabels() {
        document.getElementById('active-filter').textContent =
            currentFilter ? 'Active filters — '  + formatFilter(currentFilter)  : '';
        document.getElementById('previous-filter').textContent =
            previousFilter ? 'Previous filters — ' + formatFilter(previousFilter) : '';
    }

    function formatFilter(filter) {
        const parts = [];
        if (filter.category)  parts.push(`Category: ${filter.category}`);
        if (filter.date_from) parts.push(`From: ${filter.date_from}`);
        if (filter.date_to)   parts.push(`To: ${filter.date_to}`);
        return parts.length > 0 ? parts.join(' | ') : 'None';
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }
</script>
</body>
</html>