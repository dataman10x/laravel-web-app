<div>
@if(session('success'))
    <x-partials.notify-success />
@elseif(session('warning'))
    <x-partials.notify-warning />
@elseif(session('danger'))
    <x-partials.notify-danger />
@elseif(session('info'))
    <x-partials.notify-info />
@endif
    
</div>