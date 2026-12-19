@props(['type' => 'success'])

@if(session($type))
    <div class="mb-6 rounded-md border border-green-300 bg-green-50 px-4 py-3 wrap-anywhere text-green-800" role="alert">
        {{ session($type) }}
    </div>
@endif
