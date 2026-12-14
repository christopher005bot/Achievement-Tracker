<form class="achievement-form" method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="achievement-form-errors" role="alert">
            <p>Please check the fields below.</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="achievement-form-grid">
        <div class="achievement-field">
            <label for="title">Title <span aria-hidden="true">*</span></label>
            <input
                class="achievement-input"
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $achievement->title) }}"
                maxlength="150"
                autocomplete="off"
                required
                @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
            >
            @error('title')
                <p class="achievement-field-error" id="title-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="achievement-field">
            <label for="category">Category <span aria-hidden="true">*</span></label>
            <input
                class="achievement-input"
                id="category"
                name="category"
                type="text"
                value="{{ old('category', $achievement->category) }}"
                maxlength="100"
                autocomplete="off"
                required
                @error('category') aria-invalid="true" aria-describedby="category-error" @enderror
            >
            @error('category')
                <p class="achievement-field-error" id="category-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="achievement-field achievement-field-wide">
            <label for="description">Description <span class="achievement-optional">(optional)</span></label>
            <textarea
                class="achievement-input achievement-textarea"
                id="description"
                name="description"
                rows="5"
                maxlength="5000"
                @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
            >{{ old('description', $achievement->description) }}</textarea>
            @error('description')
                <p class="achievement-field-error" id="description-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="achievement-field">
            <label for="achieved_at">Date achieved <span class="achievement-optional">(optional)</span></label>
            <input
                class="achievement-input"
                id="achieved_at"
                name="achieved_at"
                type="date"
                value="{{ old('achieved_at', $achievement->achieved_at?->format('Y-m-d')) }}"
                @error('achieved_at') aria-invalid="true" aria-describedby="achieved-at-error" @enderror
            >
            @error('achieved_at')
                <p class="achievement-field-error" id="achieved-at-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="achievement-form-actions">
        <a class="achievement-secondary-button" href="{{ route('achievements.index') }}">Cancel</a>
        <button class="achievement-primary-button" type="submit">{{ $submitLabel }}</button>
    </div>
</form>
