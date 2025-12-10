@props(['paginator'])

@php
$perPage = $this->perPage; // ambil dari Livewire, bukan props
@endphp

@if ($paginator->hasPages())
<div class="d-flex justify-content-between flex-wrap align-items-center">

    {{-- LEFT SIDE: Total Data + Dropup --}}
    <div class="col-sm-6 col-12 my-2">
        <div class="d-flex align-items-center gap-3">

            {{-- Total Data --}}
            <span class="text-muted">
                Showing <strong>{{ $paginator->firstItem() }}</strong> - <strong>{{ $paginator->lastItem() }}</strong>
                of <strong>{{ $paginator->total() }}</strong> entries
            </span>

            {{-- Dropup for per-page --}}
            <div class="dropup">
                <button class="btn btn-outline-primary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
                    {{ $perPage }} per page
                </button>

                <ul class="dropdown-menu">
                    @foreach ([5,10,25,100] as $size)
                    <li>
                        <a
                            href="#"
                            class="dropdown-item {{ $perPage == $size ? 'active' : '' }}"
                            wire:click.prevent="$set('perPage', {{ $size }})">
                            {{ $size }} entries
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>


    {{-- RIGHT SIDE: Pagination --}}
    <div class="col-sm-6 col-12 my-2 d-flex justify-content-end">
        <nav>
            <ul class="pagination mb-0">

                {{-- PREV --}}
                @if ($paginator->onFirstPage() === false)
                <li class="page-item">
                    <a href="#" class="page-link" wire:click.prevent="previousPage">&laquo;</a>
                </li>
                @endif

                {{-- FIRST PAGE --}}
                <li class="page-item {{ $paginator->currentPage() === 1 ? 'active' : '' }}">
                    <a href="#" class="page-link" wire:click.prevent="gotoPage(1)">1</a>
                </li>

                {{-- LEFT DOTS --}}
                @if ($paginator->currentPage() > 3)
                <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif

                {{-- MIDDLE PAGES --}}
                @php
                $start = max(2, $paginator->currentPage() - 1);
                $end = min($paginator->lastPage() - 1, $paginator->currentPage() + 1);
                @endphp

                @for ($page = $start; $page <= $end; $page++)
                    <li class="page-item {{ $paginator->currentPage() === $page ? 'active' : '' }}">
                    <a href="#" class="page-link" wire:click.prevent="gotoPage({{ $page }})">
                        {{ $page }}
                    </a>
                    </li>
                    @endfor

                    {{-- RIGHT DOTS --}}
                    @if ($paginator->currentPage() < $paginator->lastPage() - 2)
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                        @endif

                        {{-- LAST PAGE --}}
                        @if ($paginator->lastPage() > 1)
                        <li class="page-item {{ $paginator->currentPage() === $paginator->lastPage() ? 'active' : '' }}">
                            <a href="#" class="page-link" wire:click.prevent="gotoPage({{ $paginator->lastPage() }})">
                                {{ $paginator->lastPage() }}
                            </a>
                        </li>
                        @endif

                        {{-- NEXT --}}
                        @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a href="#" class="page-link" wire:click.prevent="nextPage">&raquo;</a>
                        </li>
                        @endif

            </ul>

        </nav>
    </div>

</div>
@endif