
<form method="GET" action="{{ route('books.index') }}" class="mb-4">
    <input type="hidden" name="view" value="{{ $catalogView }}">
    <div class="row g-2">
        <div class="col-md-3">
            <label class="form-label">Назва книги</label>
            <div class="position-relative">
                <input type="text"
                       name="title"
                       id="book-search"
                       class="form-control"
                       value="{{ request('title') }}"
                       placeholder="Введіть назву книги"
                       maxlength="100"
                       autocomplete="off"
                       data-suggestions-url="{{ route('books.suggestions', [], false) }}">

                <div id="book-suggestions"
                     class="book-suggestions d-none">
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <label class="form-label">Категорія</label>
            <select name="category_id" class="form-select">
                <option value="">Усі категорії</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Автор</label>
            <select name="author_id" class="form-select">
                <option value="">Усі автори</option>

                @foreach ($authors as $author)
                    <option value="{{ $author->id }}"
                        @selected(request('author_id') == $author->id)>
                        {{ $author->first_name }}
                        {{ $author->last_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Рік видання</label>
            <input type="number" name="year"
                   class="form-control"
                   value="{{ request('year') }}"
                   placeholder="Введіть рік">
        </div>
    </div>

    <button type="submit" class="btn btn-primary mt-3">
        Знайти
    </button>

    <a href="{{ route('books.index', ['view' => $catalogView]) }}"
       class="btn btn-secondary mt-3">
        Скинути фільтри
    </a>
</form>

<script src="{{ asset('js/book-search.js') }}" defer></script>
