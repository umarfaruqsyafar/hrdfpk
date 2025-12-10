@props(['show' => false, 'id' => 'modalDefault', 'title' => null])

@if ($show)
<div class="modal fade show d-block" id="{{ $id }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-scrollable">
    <div class="modal-content">
      <div class="modal-header mx-2 my-1">
        <h5 class="modal-title">{{ $title }}</h5>
        {{-- BUTTON CLOSE --}}
        <button type="button"
          class="btn-close"
          wire:click="$set('showModal', null)"
          aria-label="Close"></button>
      </div>

      <div class="mx-2 pb-2">
        {{ $slot }}
      </div>

    </div>
  </div>
</div>
<div class="modal-backdrop fade show"></div>
@endif