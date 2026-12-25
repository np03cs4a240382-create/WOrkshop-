
@props(['type' => 'success'])

@if(session($type))
    <div role="status">
        {{ session($type) }}
    </div>
@endif
