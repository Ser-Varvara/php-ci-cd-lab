<x-form.input name="title" label="Назва книги" :value="$book->title" />

<x-form.input name="isbn" label="ISBN" :value="$book->isbn" />

<x-form.input name="year" label="Рік видання" type="number" :value="$book->year" />

<div class="mb-3">
    <label class="form-label">Опис</label>
    <textarea name="description"
              class="form-control @error('description') is-invalid @enderror"
              rows="3">{{ old('description', $book->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Категорія</label>
    <select name="category_id"
            class="form-select @error('category_id') is-invalid @enderror">
        <option value="">Оберіть категорію</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $book->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Автори</label>

    @foreach ($authors as $author)
        <div class="form-check">
            <input type="checkbox"
                   name="authors[]"
                   value="{{ $author->id }}"
                   id="author-{{ $author->id }}"
                   class="form-check-input"
                   @checked(in_array($author->id, old('authors', $book->authors->modelKeys())))>

            <label class="form-check-label" for="author-{{ $author->id }}">
                {{ $author->first_name }} {{ $author->last_name }}
            </label>
        </div>
    @endforeach

    @error('authors')
        <div class="text-danger">{{ $message }}</div>
    @enderror

    @error('authors.*')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-success">Зберегти</button>
<a href="{{ route('books.index') }}" class="btn btn-secondary">Скасувати</a>
