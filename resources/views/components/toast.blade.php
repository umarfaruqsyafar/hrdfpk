@php
$visible = $message ? 'show' : '';
$showToast = $this->showToast;
@endphp

@if ($showToast)
<div id="appToast"
    class="toast fade position-fixed bottom-0 end-0 m-4 responsive-toast {{ $visible }}"
    style="z-index: 1050;"
    role="alert" aria-live="assertive" aria-atomic="true">

    <div class="toast-header bg-{{ $type }} text-white">
        <strong class="me-auto">{{ ucfirst($type) }}</strong>
        <button type="button" class="btn-close btn-close-white"
            onclick="document.getElementById('appToast').classList.add('d-none');">
        </button>
    </div>

    <div class="toast-body">
        {{ $message }}
    </div>
</div>
@endif