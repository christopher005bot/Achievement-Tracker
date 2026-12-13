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
                value="{{ old('title', $goal->title) }}"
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
                value="{{ old('category', $goal->category) }}"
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
            >{{ old('description', $goal->description) }}</textarea>
            @error('description')
                <p class="achievement-field-error" id="description-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="achievement-field">
            <label for="progress">Progress <span aria-hidden="true">*</span></label>
            <div class="goal-progress-input">
                <input
                    class="achievement-input"
                    id="progress"
                    name="progress"
                    type="number"
                    min="0"
                    max="100"
                    step="1"
                    value="{{ old('progress', $goal->progress ?? 0) }}"
                    required
                    aria-describedby="progress-help"
                    @error('progress') aria-invalid="true" aria-describedby="progress-help progress-error" @enderror
                >
                <span aria-hidden="true">%</span>
            </div>
            <p class="goal-form-help" id="progress-help">Set a whole number from 0 to 100. A goal at 100% is marked completed automatically.</p>
            @error('progress')
                <p class="achievement-field-error" id="progress-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="achievement-field">
            <label for="deadline">Deadline <span class="achievement-optional">(optional)</span></label>
            <input
                class="achievement-input"
                id="deadline"
                name="deadline"
                type="date"
                value="{{ old('deadline', $goal->deadline?->format('Y-m-d')) }}"
                @error('deadline') aria-invalid="true" aria-describedby="deadline-error" @enderror
            >
            @error('deadline')
                <p class="achievement-field-error" id="deadline-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="achievement-form-actions">
        <a class="achievement-secondary-button" href="{{ route('goals.index') }}">Cancel</a>
        <button class="achievement-primary-button" type="submit">{{ $submitLabel }}</button>
    </div>
</form>
