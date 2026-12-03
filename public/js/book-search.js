document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('book-search');
    const suggestions = document.getElementById('book-suggestions');

    if (!input || !suggestions) return;

    let timer;
    let controller;

    function hideSuggestions() {
        suggestions.classList.add('d-none');
        suggestions.replaceChildren();
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);

        if (controller) controller.abort();

        hideSuggestions();

        const query = input.value.trim();

        if (query.length < 2) return;

        timer = setTimeout(async () => {
            controller = new AbortController();

            try {
                const response = await fetch(
                    input.dataset.suggestionsUrl + '?q=' +
                    encodeURIComponent(query),
                    {
                        signal: controller.signal,
                        headers: { 'Accept': 'application/json' }
                    }
                );

                if (!response.ok) return;

                const books = await response.json();

                if (input.value.trim() !== query) return;

                suggestions.replaceChildren();

                if (books.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'suggestion-empty';
                    empty.textContent = 'Книг не знайдено';

                    suggestions.appendChild(empty);
                }

                books.forEach(book => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'suggestion-item';

                    const icon = document.createElement('i');
                    icon.className = 'bi bi-book suggestion-icon';

                    const content = document.createElement('div');

                    const title = document.createElement('strong');
                    title.textContent = book.title;

                    const author = document.createElement('small');
                    author.textContent = book.authors;

                    const status = document.createElement('small');

                    status.className = book.available > 0
                        ? 'text-success'
                        : 'text-secondary';

                    status.textContent = book.available > 0
                        ? 'Доступно: ' + book.available
                        : 'Недоступна';

                    content.append(title, author, status);
                    button.append(icon, content);

                    button.addEventListener('click', () => {
                        input.value = book.title;
                        hideSuggestions();
                        input.form.requestSubmit();
                    });

                    suggestions.appendChild(button);
                });

                suggestions.classList.remove('d-none');

            } catch (error) {
                if (error.name !== 'AbortError') {
                    hideSuggestions();
                }
            }
        }, 250);
    });

    document.addEventListener('click', event => {
        if (event.target !== input &&
            !suggestions.contains(event.target)) {
            clearTimeout(timer);
            if (controller) controller.abort();
            hideSuggestions();
        }
    });

    input.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            clearTimeout(timer);
            if (controller) controller.abort();
            hideSuggestions();
        }
    });
});
