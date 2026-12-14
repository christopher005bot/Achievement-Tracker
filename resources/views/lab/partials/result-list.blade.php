@if ($results->isEmpty())
    <p class="sql-lab-empty">{{ $emptyText }}</p>
@else
    <ul class="sql-lab-results">
        @foreach ($results as $result)
            @php
                $title = is_array($result) ? ($result['title'] ?? 'Untitled achievement') : ($result->title ?? 'Untitled achievement');
                $category = is_array($result) ? ($result['category'] ?? 'Uncategorized') : ($result->category ?? 'Uncategorized');
                $description = is_array($result) ? ($result['description'] ?? null) : ($result->description ?? null);
            @endphp
            <li>
                <strong>{{ $title }}</strong>
                <span>{{ $category }}</span>
                @if ($description)
                    <p>{{ $description }}</p>
                @endif
            </li>
        @endforeach
    </ul>
@endif
