@foreach ($fields as $name => $label)
    @if ($entity === 'reservations'
        && auth()->user()?->role === 'reader'
        && in_array($name, ['user_id', 'reservation_date', 'status']))
        @continue
    @endif
    @if (isset($options[$name]))
        <div class="mb-3">
            <label class="form-label">{{ $label }}</label>

            <select name="{{ $name }}"
                    class="form-select @error($name) is-invalid @enderror">

                <option value="">Оберіть значення</option>

                @foreach ($options[$name] as $value => $text)
                    <option value="{{ $value }}"
                        @selected(old($name, $item->$name) == $value)>
                        {{ $text }}
                    </option>
                @endforeach
            </select>

            @error($name)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    @elseif (in_array($name, ['description', 'biography']))
        <div class="mb-3">
            <label class="form-label">{{ $label }}</label>

            <textarea name="{{ $name }}"
                      class="form-control @error($name) is-invalid @enderror"
                      rows="3">{{ old($name, $item->$name) }}</textarea>

            @error($name)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    @elseif ($name === 'password')
        <div class="mb-3">
            <label class="form-label">Пароль</label>

            <input type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror">

            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    @else
        <x-form.input
            :name="$name"
            :label="$label"
            :type="str_ends_with($name, '_date') ? 'date' : ($name === 'email' ? 'email' : 'text')"
            :value="$item->$name"
        />
    @endif

@endforeach

<button type="submit" class="btn btn-success">
    Зберегти
</button>

<a href="/{{ $entity }}" class="btn btn-secondary">
    Скасувати
</a>
