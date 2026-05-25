<!-- search_bar.php - Composant barre de recherche réutilisable -->
<form action="search.php" method="get" class="search-bar-form" id="search-bar-form">
    <input
        type="text"
        name="q"
        id="search-bar-input"
        placeholder="Rechercher un joueur ou une équipe..."
        class="search-bar-input"
        autocomplete="off"
        value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
    <button type="submit" class="search-bar-button">🔍</button>
    <div class="search-suggestions" id="search-suggestions" aria-live="polite"></div>
</form>
<script>
(function() {
    const input = document.getElementById('search-bar-input');
    const suggestions = document.getElementById('search-suggestions');
    const form = document.getElementById('search-bar-form');
    let timeout;

    function setFormState(active) {
        form.classList.toggle('focused', active);
    }

    function closeSuggestions() {
        suggestions.classList.remove('visible');
    }

    function renderSuggestions(items) {
        if (!items.length) {
            suggestions.innerHTML = '<div class="empty">Aucun résultat trouvé</div>';
            suggestions.classList.add('visible');
            return;
        }

        suggestions.innerHTML = items.map(item => {
            const imagePart = item.image
                ? `<img src="${item.image}" alt="${item.name}" class="search-suggestion-image">`
                : '<div class="search-suggestion-icon">🌍</div>';
            return `
                <button type="button" class="search-suggestion-item" data-href="${item.href}" data-value="${item.name}">
                    ${imagePart}
                    <div class="search-suggestion-text">
                        <span class="search-suggestion-title">${item.name}</span>
                        <span class="search-suggestion-meta">${item.meta}</span>
                    </div>
                </button>
            `;
        }).join('');
        suggestions.classList.add('visible');
    }

    async function fetchSuggestions(query) {
        try {
            const response = await fetch(`search.php?ajax=1&q=${encodeURIComponent(query)}`);
            if (!response.ok) return;
            const items = await response.json();
            renderSuggestions(items);
        } catch (error) {
            console.error('Suggestion fetch failed:', error);
            closeSuggestions();
        }
    }

    function scheduleFetch(value) {
        clearTimeout(timeout);
        if (!value) {
            closeSuggestions();
            return;
        }
        timeout = setTimeout(() => fetchSuggestions(value), 250);
    }

    input.addEventListener('focus', () => {
        setFormState(true);
        const value = input.value.trim();
        if (value) {
            scheduleFetch(value);
        }
    });

    input.addEventListener('input', () => {
        const value = input.value.trim();
        scheduleFetch(value);
    });

    input.addEventListener('blur', () => {
        setTimeout(() => {
            if (!form.contains(document.activeElement)) {
                setFormState(false);
                closeSuggestions();
            }
        }, 150);
    });

    suggestions.addEventListener('click', e => {
        const item = e.target.closest('.search-suggestion-item');
        if (!item) return;
        const value = item.dataset.value;
        const href = item.dataset.href;
        input.value = value;
        if (href) {
            window.location.href = href;
        } else {
            closeSuggestions();
        }
    });

    document.addEventListener('click', event => {
        if (!form.contains(event.target)) {
            setFormState(false);
            closeSuggestions();
        }
    });

    if (input.value.trim()) {
        setFormState(true);
    }
})();
</script>