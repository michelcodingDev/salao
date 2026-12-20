@extends('tyro-dashboard::layouts.app')

@section('title', $config['title'])

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>{{ $config['title'] }}</span>
@endsection

@push('styles')
<style>
    /* Sortable column styles */
    th.sortable { cursor: pointer; user-select: none; position: relative; }
    th.sorted-asc::after { content: '▲'; position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #f59e0b; font-size: 0.625rem; }
    th.sorted-desc::after { content: '▼'; position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #f59e0b; font-size: 0.625rem; }
    th.sortable::after { content: '▼'; position: absolute; right: 8px; top: 50%; transform: translateY(-50%); opacity: 0.3; font-size: 0.625rem; color: #94a3b8; transition: opacity 0.2s; }
    th.sortable:hover::after { opacity: 0.6; }
    th.sorted-asc::after { content: '▲'; color: #f59e0b; }
    th.sorted-desc::after { content: '▼'; color: #f59e0b; }
</style>
@endpush

@section('content')
@php
    $singularTitle = $config['singular_title'] ?? Str::singular($config['title']);
@endphp
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">{{ $config['title'] }}</h1>
        </div>
        @if(!($isReadonly ?? false))
        <a href="{{ route($dashboardRoute::name('resources.create'), $resource) }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Novo
        </a>
        @endif
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 1rem;">
    <div class="card-body">
        <form action="{{ route($dashboardRoute::name('resources.index'), $resource) }}" method="GET">
            <div class="filters-bar" style="display: flex; gap: 10px; align-items: center; justify-content: space-between;">
                <div class="search-box" style="display: flex; gap: 10px; align-items: center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" class="form-input" placeholder="Search..." value="{{ request('search') }}">
                    <!-- <button type="submit" class="btn btn-secondary">Filter</button> -->
                    @if(request()->has('search'))
                    <a href="{{ route($dashboardRoute::name('resources.index'), $resource) }}" class="btn btn-ghost">Limpar Busca</a>
                    @endif
                </div>
                <div class="dropdown" style="position: relative; display: flex; gap: 10px;">
                    <button type="button" class="btn btn-ghost text-danger" id="clearColumnFiltersBtn" style="display: none;">
                        Limpar Filtros
                    </button>
                    <button type="button" class="btn btn-secondary" id="filterColumnsBtn" style="display: flex; align-items: center; gap: 5px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                        </svg>
                        Filtrar Colunas
                    </button>
                    <div class="dropdown-menu" id="filterColumnsDropdown" style="display: none; position: absolute; top: 100%; right: 0; background: white; border: 1px solid #ddd; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 4px; min-width: 200px; padding: 0.5rem; z-index: 1000; margin-top: 4px;">
                        @foreach($config['fields'] as $key => $field)
                        @if(!($field['hide_in_index'] ?? false))
                        <label style="display: flex; align-items: center; padding: 4px 8px; cursor: pointer; color: #333; user-select: none;">
                            <input type="checkbox" class="column-toggle" data-target="{{ $key }}" checked style="margin-right: 8px;">
                            {{ $field['label'] }}
                        </label>
                        @endif
                        @endforeach
                    </div>
                    
                </div>




            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    @if($items->count())
    <div class="table-container">
        <table class="table">
                        <thead>
                <tr>
                    @php
                        $currentSort = $sort ?? 'id';
                        $currentDirection = $sortDirection ?? 'asc';
                        $canReorder = isset($config['fields']['sort_order']) && !($isReadonly ?? false);
                    @endphp
                    @if($canReorder)
                    <th class="drag-col"><span class="sr-only">Reordenar</span></th>
                    @endif
                    @foreach($config['fields'] as $key => $field)
                    @if(!($field['hide_in_index'] ?? false))
                    @if($field['sortable'] ?? false)
                    <th class="sortable" data-col="{{ $key }}" data-sort="{{ $key }}" tabindex="0" role="button" aria-label="Ordenar por {{ $field['label'] }}" style="cursor: pointer; user-select: none;">
                        {{ $field['label'] }}
                        @if($sort === $key)
                            <span class="sort-arrow {{ $sortDirection === 'asc' ? 'asc' : 'desc' }}"> {{ $sortDirection === 'asc' ? '▲' : '▼' }}</span>
                        @else
                            <span class="sort-arrow" style="opacity: 0.3;">▼</span>
                        @endif
                    </th>
                    @else
                    <th data-col="{{ $key }}">{{ $field['label'] }}</th>
                    @endif
                    @endif
                    @endforeach
                    <th style="text-align: right;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr style="cursor: pointer;" data-id="{{ $item->id }}" onclick="window.location='{{ route($dashboardRoute::name('resources.show'), [$resource, $item->id]) }}'">
                    @if($canReorder)
                    <td class="drag-col-cell">
                        <button type="button" class="drag-handle" aria-label="Arrastar para reordenar" title="Arraste para reordenar (ou use as setas ↑↓ do teclado)" onclick="event.stopPropagation()">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="9" cy="5" r="1.8"/><circle cx="15" cy="5" r="1.8"/><circle cx="9" cy="12" r="1.8"/><circle cx="15" cy="12" r="1.8"/><circle cx="9" cy="19" r="1.8"/><circle cx="15" cy="19" r="1.8"/></svg>
                        </button>
                    </td>
                    @endif
                    @foreach($config['fields'] as $key => $field)
                    @if(!($field['hide_in_index'] ?? false))
                    <td data-col="{{ $key }}">
                        @if($field['type'] === 'file' || in_array($key, ['cover', 'image', 'photo', 'avatar', 'thumbnail'], true))
                        @if($item->$key)
                        @php
                            $rawPath = (string) parse_url((string) $item->$key, PHP_URL_PATH);
                            $thumbPath = ltrim(preg_replace('#^\./#', '', $rawPath), '/');
                            $thumbExt = strtolower(pathinfo($thumbPath, PATHINFO_EXTENSION));
                            $thumbSrc = null;
                            if (in_array($thumbExt, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif'], true)) {
                                $thumbSrc = str_starts_with((string) $item->$key, 'http')
                                    ? $item->$key
                                    : (file_exists(public_path($thumbPath)) ? asset($thumbPath) : Storage::url($thumbPath));
                            }
                        @endphp
                        @if($thumbSrc)
                        <button type="button" class="resource-thumb-btn" onclick="event.stopPropagation(); openLightbox('{{ $thumbSrc }}', '{{ addslashes($item->title ?? $item->name ?? $item->label ?? '') }}')" title="Ver imagem em tamanho maior">
                            <img class="resource-thumb" src="{{ $thumbSrc }}" alt="{{ $item->title ?? $item->name ?? $item->label ?? '' }}" loading="lazy">
                        </button>
                        @else
                        <a href="{{ Storage::url($item->$key) }}" target="_blank" style="color: var(--primary); text-decoration: none;" onclick="event.stopPropagation()">Ver</a>
                        @endif
                        @else
                        -
                        @endif
                        @elseif($field['type'] === 'multiselect' || ($field['type'] === 'checkbox' && isset($field['relationship'])))
                        @if(isset($field['relationship']))
                        {{ $item->{$field['relationship']}->pluck($field['option_label'] ?? 'name')->implode(', ') }}
                        @else
                        {{ is_array($item->$key) ? implode(', ', $item->$key) : $item->$key }}
                        @endif
                        @elseif(($field['type'] === 'select' || $field['type'] === 'radio') && isset($field['options']))
                        {{ $field['options'][$item->$key] ?? $item->$key }}
                        @elseif(isset($field['relationship']))
                        {{ optional($item->{$field['relationship']})->{$field['option_label'] ?? 'name'} ?? '-' }}
                        @elseif($field['type'] === 'boolean' || ($field['type'] === 'checkbox' && ! isset($field['relationship'])))
                        @php
                            // Labels verde/amarelo em vez do valor cru (1/""): os campos
                            // de bool na config do Tyro são do tipo "checkbox". Na coluna
                            // "Ativo" o rótulo repete o conceito; nos demais, Sim/Não.
                            $badgeOn = (bool) $item->$key;
                            $badgeLabel = ($field['label'] ?? '') === 'Ativo'
                                ? ($badgeOn ? 'Ativo' : 'Inativo')
                                : ($badgeOn ? 'Sim' : 'Não');
                        @endphp
                        <span class="badge {{ $badgeOn ? 'badge-success' : 'badge-warning' }}">{{ $badgeLabel }}</span>
                        @elseif($field['type'] === 'richtext')
                        {{ Str::limit(strip_tags($item->$key), 50) }}
                        @elseif($field['type'] === 'markdown')
                        {{ Str::limit(strip_tags($item->$key), 50) }}
                        @else
                        {{ Str::limit($item->$key, 50) }}
                        @endif
                    </td>
                    @endif
                    @endforeach
                    <td style="text-align: right;" onclick="event.stopPropagation()">
                        <div class="actions-dropdown">
                            <button type="button" class="btn btn-icon btn-ghost actions-dropdown-toggle" title="Ações" aria-label="Ações" aria-haspopup="menu" aria-expanded="false">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="5" r="1.8" />
                                    <circle cx="12" cy="12" r="1.8" />
                                    <circle cx="12" cy="19" r="1.8" />
                                </svg>
                            </button>
                            <div class="actions-dropdown-menu" role="menu">
                                <a role="menuitem" href="{{ route($dashboardRoute::name('resources.show'), [$resource, $item->id]) }}" class="actions-dropdown-item">Visualizar</a>
                                @if(!($isReadonly ?? false))
                                <a role="menuitem" href="{{ route($dashboardRoute::name('resources.edit'), [$resource, $item->id]) }}" class="actions-dropdown-item">Editar</a>
                                <form action="{{ route($dashboardRoute::name('resources.destroy'), [$resource, $item->id]) }}" method="POST" style="display: inline;" id="delete-resource-item-form-{{ $item->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button role="menuitem" type="button" class="actions-dropdown-item actions-dropdown-danger" onclick="event.preventDefault(); if(confirm('Tem certeza que deseja excluir este item?')) document.getElementById('delete-resource-item-form-{{ $item->id }}').submit();">Excluir</button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
    <div class="pagination">
        {{ $items->links() }}
    </div>
    @endif
    @else
    <div class="empty-state">
        <div class="empty-state-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
        </div>
        <h3>Nenhum {{ strtolower($config['title']) }} encontrado</h3>
        <p>Comece criando um novo {{ strtolower($singularTitle) }}.</p>
        @if(!($isReadonly ?? false))
        <a href="{{ route($dashboardRoute::name('resources.create'), $resource) }}" class="btn btn-primary">Criar {{ $singularTitle }}</a>
        @endif
    </div>
    @endif
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Default list order is the dragged position (sort_order asc)
        @if(isset($config['fields']['sort_order']))
            const initialParams = new URLSearchParams(window.location.search);
            if (!initialParams.has('sort_by')) {
                initialParams.set('sort_by', 'sort_order');
                initialParams.set('sort_dir', 'asc');
                window.location.replace(window.location.pathname + '?' + initialParams.toString());
            }
        @endif
        const resourceName = '{{ $resource }}';
        const storageKey = 'tyro_hidden_cols_' + resourceName;
        const dropdownBtn = document.getElementById('filterColumnsBtn');
        const dropdownMenu = document.getElementById('filterColumnsDropdown');
        const clearFiltersBtn = document.getElementById('clearColumnFiltersBtn');
        const checkboxes = document.querySelectorAll('.column-toggle');

        // Toggle dropdown
        dropdownBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isVisible = dropdownMenu.style.display === 'block';
            dropdownMenu.style.display = isVisible ? 'none' : 'block';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!dropdownMenu.contains(e.target) && e.target !== dropdownBtn) {
                dropdownMenu.style.display = 'none';
            }
        });

        // Prevent closing when clicking inside dropdown
        dropdownMenu.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        // Load saved state
        const loadState = () => {
            const savedState = localStorage.getItem(storageKey);
            if (savedState) {
                const hiddenCols = JSON.parse(savedState);
                if (hiddenCols.length > 0) {
                    checkboxes.forEach(cb => {
                        const colKey = cb.dataset.target;
                        if (hiddenCols.includes(colKey)) {
                            cb.checked = false;
                            toggleColumn(colKey, false);
                        } else {
                            cb.checked = true;
                            toggleColumn(colKey, true);
                        }
                    });
                    updateClearButtonVisibility();
                }
            }
        };

        // Save state
        const saveState = () => {
            const hiddenCols = [];
            checkboxes.forEach(cb => {
                if (!cb.checked) {
                    hiddenCols.push(cb.dataset.target);
                }
            });
            localStorage.setItem(storageKey, JSON.stringify(hiddenCols));
            updateClearButtonVisibility();
        };

        // Update Clear Button Visibility
        const updateClearButtonVisibility = () => {
            const hasHiddenCols = Array.from(checkboxes).some(cb => !cb.checked);
            clearFiltersBtn.style.display = hasHiddenCols ? 'inline-block' : 'none';
        };

        // Toggle column visibility
        const toggleColumn = (colKey, show) => {
            const cells = document.querySelectorAll(`[data-col="${colKey}"]`);
            cells.forEach(cell => {
                cell.style.display = show ? '' : 'none';
            });
        };

        // Clear Filters
        clearFiltersBtn.addEventListener('click', function () {
            checkboxes.forEach(cb => {
                cb.checked = true;
                toggleColumn(cb.dataset.target, true);
            });
            localStorage.removeItem(storageKey);
            updateClearButtonVisibility();
        });

        // Handle checkbox changes
        checkboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                toggleColumn(this.dataset.target, this.checked);
                saveState();
            });
        });

        // Initial load
        loadState();

        // Drag to reorder (T139): handle makes the row draggable; dropping
        // persists the new order in sort_order via the reorder endpoint.
        const reorderRowEls = document.querySelectorAll('.table tbody tr[data-id]');
        if (reorderRowEls.length) {

            let dragRow = null;

            function saveReorder() {
                const ids = Array.from(document.querySelectorAll('.table tbody tr[data-id]')).map(function (tr) { return tr.dataset.id; });
                const params = new URLSearchParams(window.location.search);
                params.set('sort_by', 'sort_order');
                params.set('sort_dir', 'asc');

                fetch('{{ url('dashboard/resources') }}/' + resourceName + '/reorder', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ ids: ids }),
                }).then(function (response) {
                    if (!response.ok) { throw new Error('reorder failed'); }
                    window.location.search = params.toString();
                }).catch(function () {
                    window.location.reload();
                });
            }

            reorderRowEls.forEach(function (row) {
                row.addEventListener('dragstart', function (e) {
                    dragRow = row;
                    row.classList.add('dragging-row');
                    if (e.dataTransfer) {
                        e.dataTransfer.effectAllowed = 'move';
                        try { e.dataTransfer.setData('text/plain', row.dataset.id); } catch (_) {}
                    }
                });

                row.addEventListener('dragend', function () {
                    const moved = row.dataset.moved === '1';
                    row.draggable = false;
                    row.classList.remove('dragging-row');
                    document.querySelectorAll('.drag-over-before, .drag-over-after').forEach(function (el) {
                        el.classList.remove('drag-over-before', 'drag-over-after');
                    });
                    if (moved) {
                        row.dataset.moved = '';
                        saveReorder();
                    }
                    dragRow = null;
                });

                row.addEventListener('dragover', function (e) {
                    if (!dragRow || dragRow === row) { return; }
                    e.preventDefault();
                    const rect = row.getBoundingClientRect();
                    const before = (e.clientY - rect.top) < rect.height / 2;
                    row.classList.toggle('drag-over-before', before);
                    row.classList.toggle('drag-over-after', !before);
                    if (before) {
                        row.parentNode.insertBefore(dragRow, row);
                    } else {
                        row.after(dragRow);
                    }
                    dragRow.dataset.moved = '1';
                });
            });

            document.querySelectorAll('.drag-handle').forEach(function (handle) {
                const row = handle.closest('tr');

                handle.addEventListener('pointerdown', function () {
                    row.draggable = true;
                });
                handle.addEventListener('click', function (e) {
                    e.stopPropagation();
                });
                handle.addEventListener('keydown', function (e) {
                    if (e.key !== 'ArrowUp' && e.key !== 'ArrowDown') { return; }
                    e.preventDefault();
                    const sibling = e.key === 'ArrowUp' ? row.previousElementSibling : row.nextElementSibling;
                    if (!sibling || !sibling.dataset.id) { return; }
                    if (e.key === 'ArrowUp') {
                        row.parentNode.insertBefore(row, sibling);
                    } else {
                        sibling.after(row);
                    }
                    saveReorder();
                });
            });
        }

        // Actions dropdown (T138): one menu per row instead of three buttons
        function closeActionsDropdowns() {
            document.querySelectorAll('.actions-dropdown.open').forEach(function (el) {
                el.classList.remove('open');
                el.querySelector('.actions-dropdown-toggle')?.setAttribute('aria-expanded', 'false');
            });
        }

        document.querySelectorAll('.actions-dropdown-toggle').forEach(function (toggle) {
            toggle.addEventListener('click', function (e) {
                e.stopPropagation();
                const dropdown = toggle.closest('.actions-dropdown');
                const isOpen = dropdown.classList.contains('open');
                closeActionsDropdowns();
                if (!isOpen) {
                    dropdown.classList.add('open');
                    toggle.setAttribute('aria-expanded', 'true');
                }
            });
        });

        document.addEventListener('click', closeActionsDropdowns);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeActionsDropdowns();
            }
        });

        // Native Tyro sorting: sortable headers reload with sort_by/sort_dir
        document.querySelectorAll('th.sortable[data-sort]').forEach(function (th) {
            function toggleSort() {
                const key = th.dataset.sort;
                const params = new URLSearchParams(window.location.search);
                const currentSort = '{{ $sort ?? '' }}';
                const currentDirection = '{{ $sortDirection ?? 'desc' }}';
                params.set('sort_by', key);
                params.set('sort_dir', currentSort === key && currentDirection === 'asc' ? 'desc' : 'asc');
                window.location.search = params.toString();
            }

            th.addEventListener('click', toggleSort);
            th.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    toggleSort();
                }
            });
        });

        // Highlight sorted column and update sort arrows
        @if($sort)
            const sortedTh = document.querySelector('th[data-col="{{ $sort }}"]');
            if (sortedTh) {
                sortedTh.classList.add('sorted-{{ $sortDirection }}');
                const sortArrow = sortedTh.querySelector('.sort-arrow');
                if (sortArrow) {
                    sortArrow.textContent = '{{ $sortDirection === "asc" ? "▲" : "▼" }}';
                    sortArrow.classList.remove('asc', 'desc');
                    sortArrow.classList.add('{{ $sortDirection }}');
                }
            }
        @endif
    });
</script>

<!-- Lightbox para visualizar imagem em tamanho maior -->
<div id="image-lightbox" class="lightbox-overlay" role="dialog" aria-modal="true" aria-label="Visualizar imagem" style="display: none;">
    <div class="lightbox-content">
        <button type="button" class="lightbox-close" onclick="closeLightbox()" aria-label="Fechar">×</button>
        <img id="lightbox-img" src="" alt="" class="lightbox-image">
        <p id="lightbox-caption" class="lightbox-caption"></p>
    </div>
</div>

<script>
    function openLightbox(src, caption) {
        var overlay = document.getElementById('image-lightbox');
        var img = document.getElementById('lightbox-img');
        var cap = document.getElementById('lightbox-caption');
        if (!overlay || !img) return;
        img.src = src;
        img.alt = caption || '';
        cap.textContent = caption || '';
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        overlay.focus();
    }

    function closeLightbox() {
        var overlay = document.getElementById('image-lightbox');
        if (!overlay) return;
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    }

    // Fechar com ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeLightbox();
        }
    });

    // Fechar clicando fora da imagem
    document.getElementById('image-lightbox')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeLightbox();
        }
    });
</script>

<style>
    .lightbox-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 1rem;
        cursor: pointer;
    }

    .lightbox-content {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: default;
    }

    .lightbox-image {
        max-width: 100%;
        max-height: 75vh;
        object-fit: contain;
        border-radius: 0.5rem;
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
    }

    .lightbox-caption {
        margin-top: 0.75rem;
        color: #fff;
        font-size: 0.9375rem;
        text-align: center;
        max-width: 80vw;
    }

    .lightbox-close {
        position: absolute;
        top: 0.5rem;
        right: 1rem;
        background: rgba(0, 0, 0, 0.6);
        color: #fff;
        border: none;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
        z-index: 1001;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-close:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .resource-thumb-btn {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        display: inline-block;
    }

    .resource-thumb-btn img {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 0.375rem;
    }

    /* Ajuste para não haver duplo @endsection */
</style>
@endsection