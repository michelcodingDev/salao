@extends('tyro-dashboard::layouts.app')

@section('title', 'Editar ' . ($config['singular_title'] ?? Str::singular($config['title'])))

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route($dashboardRoute::name('resources.index'), $resource) }}">{{ $config['title'] }}</a>
<span class="breadcrumb-separator">/</span>
<span>Editar</span>
@endsection

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @foreach($config['fields'] as $key => $field)
        @if (($field['type'] ?? '') === 'richtext')
            (function () {
                var key = '{{ $key }}';
                if (document.getElementById('editor-' + key)) {
                    var quill = new Quill('#editor-' + key, {
                        theme: 'snow'
                    });
                    var textarea = document.getElementById(key);

                    // Set initial content
                    if (textarea.value) {
                        quill.root.innerHTML = textarea.value;
                    }

                    quill.on('text-change', function () {
                        textarea.value = quill.root.innerHTML;
                    });
                }
            })();
        @endif
        @endforeach
    });
</script>
@endpush

@section('content')
@php
    $singularTitle = $config['singular_title'] ?? Str::singular($config['title']);
@endphp
<div class="page-header">
    <div style="display: flex; align-items: center; gap: 1rem;">
        <a href="{{ route($dashboardRoute::name('resources.index'), $resource) }}" class="btn btn-ghost" title="Back to {{ $config['title'] }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="page-title">Editar {{ $singularTitle }}</h1>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form id="resource-form" action="{{ route($dashboardRoute::name('resources.update'), [$resource, $item->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @foreach($config['fields'] as $key => $field)
            @if(($field['hide_in_form'] ?? false) || ($field['hide_in_edit'] ?? false))
            @continue
            @endif

            @if($field['type'] === 'hidden')
            <input type="hidden" name="{{ $key }}" value="{{ old($key, $item->$key) }}">
            @continue
            @endif

            @if($field['type'] === 'password')
            {{-- For password, don't show value, and maybe handle updating differently --}}
            <div class="form-group" style="margin-bottom: 1rem;">
                <label for="{{ $key }}" class="form-label">{{ $field['label'] }} <small>(Leave blank to keep current)</small></label>
                <input type="password" name="{{ $key }}" id="{{ $key }}" class="form-input @error($key) is-invalid @enderror">
                @error($key)
                @if(config('tyro-dashboard.resource_ui.show_field_errors', true))
                <div class="form-error" style="color: var(--danger); font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @endif
                @enderror
            </div>
            @continue
            @endif

            <div class="form-group" style="margin-bottom: 1rem;">
                <label for="{{ $key }}" class="form-label">{{ $field['label'] }}</label>

                @if($field['type'] === 'textarea')
                <textarea name="{{ $key }}" id="{{ $key }}" class="form-input @error($key) is-invalid @enderror" rows="5" placeholder="{{ $field['placeholder'] ?? '' }}" {{ ($field['readonly'] ?? false) ? 'readonly' : '' }} @if(isset($field['attributes'])) @foreach($field['attributes'] as $attr => $value) {{ $attr }}="{{ $value }}" @endforeach @endif>{{ old($key, $item->$key) }}</textarea>

                @elseif($field['type'] === 'richtext')
                <div class="richtext-wrapper">
                    <div id="editor-{{ $key }}" style="height: 200px; background: #fff;"></div>
                    <textarea name="{{ $key }}" id="{{ $key }}" style="display:none">{{ old($key, $item->$key) }}</textarea>
                </div>

                @elseif($field['type'] === 'markdown')
                <x-tyro-dashboard-editor name="{{ $key }}" id="{{ $key }}" :value="old($key, $item->$key)" placeholder="{{ $field['placeholder'] ?? '' }}" :label="null" :show-error="false" />

                @elseif($field['type'] === 'select')
                @if($field['multiple'] ?? false)
                <select name="{{ $key }}[]" id="{{ $key }}" class="form-select @error($key) is-invalid @enderror" multiple>
                    @if(isset($options[$key]))
                    @foreach($options[$key] as $option)
                    <option value="{{ $option->id }}" {{ in_array($option->id, old($key, $selectedValues[$key] ?? [])) ? 'selected' : '' }}>
                        {{ $option->{$field['option_label'] ?? 'name'} }}
                    </option>
                    @endforeach
                    @elseif(isset($field['options']))
                    @foreach($field['options'] as $value => $label)
                    @php
                    $optionValue = is_int($value) ? $label : $value;
                    $optionLabel = $label;
                    @endphp
                    <option value="{{ $optionValue }}" {{ in_array($optionValue, old($key, $selectedValues[$key] ?? [])) ? 'selected' : '' }}>
                        {{ $optionLabel }}
                    </option>
                    @endforeach
                    @endif
                </select>
                @else
                <select name="{{ $key }}" id="{{ $key }}" class="form-select @error($key) is-invalid @enderror">
                    <option value="">Select {{ $field['label'] }}</option>
                    @if(isset($options[$key]))
                    @foreach($options[$key] as $option)
                    <option value="{{ $option->id }}" {{ old($key, $item->$key) == $option->id ? 'selected' : '' }}>
                        {{ $option->{$field['option_label'] ?? 'name'} }}
                    </option>
                    @endforeach
                    @elseif(isset($field['options']))
                    @foreach($field['options'] as $value => $label)
                    @php
                    $optionValue = is_int($value) ? $label : $value;
                    $optionLabel = $label;
                    @endphp
                    <option value="{{ $optionValue }}" {{ old($key, $item->$key) == $optionValue ? 'selected' : '' }}>
                        {{ $optionLabel }}
                    </option>
                    @endforeach
                    @endif
                </select>
                @endif

                @elseif($field['type'] === 'multiselect')
                <select name="{{ $key }}[]" id="{{ $key }}" class="form-select @error($key) is-invalid @enderror" multiple>
                    @if(isset($options[$key]))
                    @foreach($options[$key] as $option)
                    <option value="{{ $option->id }}" {{ in_array($option->id, old($key, $selectedValues[$key] ?? ($item->$key ?? []))) ? 'selected' : '' }}>
                        {{ $option->{$field['option_label'] ?? 'name'} }}
                    </option>
                    @endforeach
                    @elseif(isset($field['options']))
                    @foreach($field['options'] as $value => $label)
                    @php
                    $optionValue = is_int($value) ? $label : $value;
                    $optionLabel = $label;
                    @endphp
                    <option value="{{ $optionValue }}" {{ in_array($optionValue, old($key, $item->$key ?? [])) ? 'selected' : '' }}>
                        {{ $optionLabel }}
                    </option>
                    @endforeach
                    @endif
                </select>

                @elseif($field['type'] === 'radio')
                <div class="radio-group">
                    @if(isset($options[$key]))
                    @foreach($options[$key] as $option)
                    <div class="form-check">
                        <input type="radio" name="{{ $key }}" id="{{ $key }}_{{ $option->id }}" value="{{ $option->id }}" {{ old($key, $item->$key) == $option->id ? 'checked' : '' }}>
                        <label for="{{ $key }}_{{ $option->id }}">{{ $option->{$field['option_label'] ?? 'name'} }}</label>
                    </div>
                    @endforeach
                    @elseif(isset($field['options']))
                    @foreach($field['options'] as $value => $label)
                    @php
                    $optionValue = is_int($value) ? $label : $value;
                    $optionLabel = $label;
                    @endphp
                    <div class="form-check">
                        <input type="radio" name="{{ $key }}" id="{{ $key }}_{{ $optionValue }}" value="{{ $optionValue }}" {{ old($key, $item->$key) == $optionValue ? 'checked' : '' }}>
                        <label for="{{ $key }}_{{ $optionValue }}">{{ $optionLabel }}</label>
                    </div>
                    @endforeach
                    @endif
                </div>

                @elseif($field['type'] === 'checkbox' && (isset($options[$key]) || isset($field['options'])))
                <div class="checkbox-group">
                    @if(isset($options[$key]))
                    @foreach($options[$key] as $option)
                    <div class="form-check">
                        <input type="checkbox" name="{{ $key }}[]" id="{{ $key }}_{{ $option->id }}" value="{{ $option->id }}" {{ in_array($option->id, old($key, $selectedValues[$key] ?? ($item->$key ?? []))) ? 'checked' : '' }}>
                        <label for="{{ $key }}_{{ $option->id }}">{{ $option->{$field['option_label'] ?? 'name'} }}</label>
                    </div>
                    @endforeach
                    @elseif(isset($field['options']))
                    @foreach($field['options'] as $value => $label)
                    @php
                    $optionValue = is_int($value) ? $label : $value;
                    $optionLabel = $label;
                    @endphp
                    <div class="form-check">
                        <input type="checkbox" name="{{ $key }}[]" id="{{ $key }}_{{ $optionValue }}" value="{{ $optionValue }}" {{ in_array($optionValue, old($key, $item->$key ?? [])) ? 'checked' : '' }}>
                        <label for="{{ $key }}_{{ $optionValue }}">{{ $optionLabel }}</label>
                    </div>
                    @endforeach
                    @endif
                </div>

                @elseif(($field['type'] ?? null) === 'feature_list')
                @php
                    $featureValues = old('features', $item->features->sortBy('sort_order')->pluck('text')->all() ?: ['']);
                @endphp
                <div class="feature-repeater" data-feature-repeater>
                    <div class="feature-repeater-items">
                        @foreach($featureValues as $featureValue)
                        <div class="feature-repeater-row">
                            <input type="text" name="features[]" class="form-input" value="{{ $featureValue }}" placeholder="Ex.: Piscina de bolinha" maxlength="255">
                            <button type="button" class="btn btn-ghost" data-feature-remove aria-label="Remover item do plano" title="Remover">−</button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-secondary" data-feature-add>+ Adicionar item</button>
                </div>

                @elseif($field['type'] === 'file')
                @php
                    $displayImage = $field['display_image'] ?? false;
                    $displayImagePosition = $field['display_image_position'] ?? 'top';
                    $isImage = !empty($item->$key) && $displayImage && preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $item->$key);
                    $isVideoUpload = $key === 'video_file';
                    $uploadAccept = $isVideoUpload ? 'video/mp4,video/webm' : 'image/*';
                    $uploadTitle = $isVideoUpload ? 'Arraste o vídeo ou clique para enviar' : 'Arraste a imagem ou clique para enviar';
                @endphp
                
                @if($isImage && $displayImagePosition === 'top')
                <div style="margin-bottom: 0.5rem;">
                    <img src="{{ Storage::url($item->$key) }}" alt="Imagem atual" style="width: 200px; height: auto; border: 1px solid var(--border); border-radius: 4px;">
                </div>
                @endif
                
                @if($field['readonly'] ?? false)
                <input type="file" name="{{ $key }}" id="{{ $key }}" class="form-input @error($key) is-invalid @enderror" readonly @if(isset($field['attributes'])) @foreach($field['attributes'] as $attr => $value) {{ $attr }}="{{ $value }}" @endforeach @endif>
                @else
                <div class="upload-dropzone" data-upload-dropzone data-upload-title="{{ $uploadTitle }}">
                    <input type="file" name="{{ $key }}" id="{{ $key }}" class="upload-input @error($key) is-invalid @enderror" accept="{{ $uploadAccept }}" @if(isset($field['attributes'])) @foreach($field['attributes'] as $attr => $value) {{ $attr }}="{{ $value }}" @endforeach @endif>
                    <label for="{{ $key }}" class="upload-dropzone-area">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0-4 4m4-4 4 4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg>
                        <span class="upload-title">{{ $uploadTitle }}</span>
                        <span class="upload-hint" data-upload-filename data-default="{{ !empty($item->$key) ? 'Atual: '.basename($item->$key).' (clique ou arraste para trocar)' : 'Nenhum arquivo escolhido' }}">{{ !empty($item->$key) ? 'Atual: '.basename($item->$key).' (clique ou arraste para trocar)' : 'Nenhum arquivo escolhido' }}</span>
                    </label>
                </div>
                @endif
                @if(!empty($item->$key))
                <div style="margin-top: 0.5rem;">
                    <small>Arquivo atual: <a href="{{ Storage::url($item->$key) }}" target="_blank">{{ basename($item->$key) }}</a></small>
                </div>
                @endif
                
                @if($isImage && $displayImagePosition === 'bottom')
                <div style="margin-top: 0.5rem;">
                    <img src="{{ Storage::url($item->$key) }}" alt="Imagem atual" style="width: 200px; height: auto; border: 1px solid var(--border); border-radius: 4px;">
                </div>
                @endif

                @elseif($field['type'] === 'boolean' || ($field['type'] === 'checkbox' && $field['label'] === 'Ativo'))
                <label class="toggle-projeto" for="{{ $key }}">
                    <input type="checkbox" name="{{ $key }}" id="{{ $key }}" value="1" class="toggle-input visually-hidden" {{ old($key, $item->$key) ? 'checked' : '' }}>
                    <span class="toggle-slider {{ old($key, $item->$key) ? 'toggle-slider-success' : 'toggle-slider-warning' }}"></span>
                    <span class="toggle-label">{{ old($key, $item->$key) ? 'Ativo' : 'Inativo' }}</span>
                </label>

                @else
                <input type="{{ $field['type'] }}" name="{{ $key }}" id="{{ $key }}" class="form-input @error($key) is-invalid @enderror" value="{{ old($key, $item->$key) }}" placeholder="{{ $field['placeholder'] ?? '' }}" {{ ($field['readonly'] ?? false) ? 'readonly' : '' }} @if(isset($field['attributes'])) @foreach($field['attributes'] as $attr => $value) {{ $attr }}="{{ $value }}" @endforeach @endif>
                @endif

                @if(isset($field['help_text']))
                <div class="form-help-text" style="color: var(--text-secondary); font-size: 0.875rem; margin-top: 0.25rem;">{{ $field['help_text'] }}</div>
                @endif

                @error($key)
                @if(config('tyro-dashboard.resource_ui.show_field_errors', true))
                <div class="form-error" style="color: var(--danger); font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @endif
                @enderror
            </div>
            @endforeach

            <div class="form-actions" style="margin-top: 1.5rem;">
                <a href="{{ route($dashboardRoute::name('resources.index'), $resource) }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Atualizar {{ $singularTitle }}</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.querySelectorAll('[data-upload-dropzone]').forEach(function (zone) {
        var input = zone.querySelector('input[type="file"]');
        var filename = zone.querySelector('[data-upload-filename]');
        if (!input || !filename) return;

        function syncFilename() {
            var hasFile = input.files && input.files.length;
            var hasDefaultFile = (filename.dataset.default || '').startsWith('Atual:');
            filename.textContent = hasFile ? input.files[0].name : filename.dataset.default;

            // Feedback "Arquivo anexado" (T167/T169)
            if (hasFile || hasDefaultFile) {
                zone.classList.add('upload-success');
                var title = zone.querySelector('.upload-title');
                if (title) {
                    title.textContent = hasFile ? ('Arquivo anexado: ' + input.files[0].name) : ('Arquivo anexado: ' + filename.dataset.default.replace('Atual: ', ''));
                    title.style.color = 'var(--success)';
                }
            } else {
                zone.classList.remove('upload-success');
                var title = zone.querySelector('.upload-title');
                if (title) {
                    title.textContent = zone.dataset.uploadTitle || 'Arraste o arquivo ou clique para enviar';
                }
            }

            var typeSelect = document.getElementById('type');
            if (typeSelect && input.id === 'video_file') {
                var hasUploadedFile = hasFile || hasDefaultFile;
                if (hasUploadedFile) {
                    typeSelect.value = 'self';
                }
            }
        }

        var srcInput = document.getElementById('src');
        var typeSelectForUrl = document.getElementById('type');
        if (srcInput && typeSelectForUrl) {
            srcInput.addEventListener('input', function () {
                var url = srcInput.value.toLowerCase();
                if (url.includes('youtube.com') || url.includes('youtu.be')) {
                    typeSelectForUrl.value = 'youtube';
                } else if (url.includes('vimeo.com')) {
                    typeSelectForUrl.value = 'vimeo';
                }
            });
        }

        function accepts(file) {
            var accept = (input.getAttribute('accept') || '').split(',').map(function (s) { return s.trim(); }).filter(Boolean);
            if (!accept.length) return true;
            return accept.some(function (token) {
                return token.endsWith('/*') ? file.type.startsWith(token.slice(0, -1)) : file.type === token;
            });
        }

        input.addEventListener('change', syncFilename);

        ['dragenter', 'dragover'].forEach(function (eventName) {
            zone.addEventListener(eventName, function (e) {
                e.preventDefault();
                zone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (eventName) {
            zone.addEventListener(eventName, function (e) {
                e.preventDefault();
                zone.classList.remove('is-dragover');
            });
        });

        zone.addEventListener('drop', function (e) {
            e.preventDefault();
            var files = Array.from(e.dataTransfer.files || []).filter(accepts);
            if (!files.length) return;
            var transfer = new DataTransfer();
            files.forEach(function (file) { transfer.items.add(file); });
            input.files = transfer.files;
            syncFilename();
        });

        syncFilename();
    });
</script>
<script>
    // Toggle Ativo/Inativo: alterna classes verde/amarelo dinamicamente ao clicar
    document.querySelectorAll('.toggle-projeto').forEach(function (toggle) {
        var input = toggle.querySelector('.toggle-input');
        var slider = toggle.querySelector('.toggle-slider');
        var label = toggle.querySelector('.toggle-label');

        function updateToggle() {
            if (input.checked) {
                slider.classList.remove('toggle-slider-warning');
                slider.classList.add('toggle-slider-success');
                if (label) label.textContent = 'Ativo';
            } else {
                slider.classList.remove('toggle-slider-success');
                slider.classList.add('toggle-slider-warning');
                if (label) label.textContent = 'Inativo';
            }
        }

        input.addEventListener('change', updateToggle);
        updateToggle(); // estado inicial
    });
</script>
<script>
    document.querySelectorAll('[data-feature-repeater]').forEach(function (repeater) {
        var items = repeater.querySelector('.feature-repeater-items');
        var addButton = repeater.querySelector('[data-feature-add]');

        function makeRow(value) {
            var row = document.createElement('div');
            row.className = 'feature-repeater-row';

            var input = document.createElement('input');
            input.type = 'text';
            input.name = 'features[]';
            input.className = 'form-input';
            input.maxLength = 255;
            input.placeholder = 'Ex.: Cama elástica';
            input.value = value || '';

            var removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn btn-ghost';
            removeButton.setAttribute('data-feature-remove', '');
            removeButton.setAttribute('aria-label', 'Remover item do plano');
            removeButton.title = 'Remover';
            removeButton.textContent = '−';
            removeButton.addEventListener('click', function () {
                if (items.children.length > 1) {
                    row.remove();
                } else {
                    input.value = '';
                }
            });

            row.appendChild(input);
            row.appendChild(removeButton);
            return row;
        }

        addButton.addEventListener('click', function () {
            var row = makeRow('');
            items.appendChild(row);
            row.querySelector('input').focus();
        });

        repeater.querySelectorAll('[data-feature-remove]').forEach(function (button) {
            button.addEventListener('click', function () {
                var row = button.closest('.feature-repeater-row');
                if (items.children.length > 1) {
                    row.remove();
                } else {
                    row.querySelector('input').value = '';
                }
            });
        });
    });
</script>
<script>
    // AJAX submit (T143), same loading pattern as the login form:
    // button shows "Salvando...", gets the loading class and disables itself.
    var resourceForm = document.getElementById('resource-form');
    if (resourceForm) {
        resourceForm.addEventListener('submit', function (e) {
            // T152: não salva antes da capa do vídeo terminar de ser gerada.
            if (window.__videoCoverPending) {
                e.preventDefault();
                var coverStatus = document.querySelector('[data-cover-status]');
                if (coverStatus) {
                    coverStatus.textContent = 'Aguarde — a capa do vídeo ainda está sendo gerada…';
                }
                return;
            }
            var submitBtn = resourceForm.querySelector('button[type="submit"]');
            if (!submitBtn || submitBtn.dataset.submitting) {
                return;
            }

            e.preventDefault();

            var originalText = submitBtn.textContent;
            submitBtn.dataset.submitting = '1';
            submitBtn.textContent = 'Salvando...';
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;

            function restoreBtn() {
                delete submitBtn.dataset.submitting;
                submitBtn.textContent = originalText;
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            }

            function showFormErrors(messages) {
                var box = document.getElementById('resource-form-errors');
                if (!box) {
                    box = document.createElement('div');
                    box.id = 'resource-form-errors';
                    box.setAttribute('role', 'alert');
                    resourceForm.parentNode.insertBefore(box, resourceForm);
                }
                box.textContent = '';
                var list = document.createElement('ul');
                messages.forEach(function (message) {
                    var item = document.createElement('li');
                    item.textContent = message;
                    list.appendChild(item);
                });
                box.appendChild(list);
                box.scrollIntoView({ block: 'start' });
            }

            fetch(resourceForm.action, {
                method: 'POST',
                body: new FormData(resourceForm),
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            }).then(async function (response) {
                if (response.status === 422) {
                    var data = await response.json().catch(function () { return {}; });
                    var messages = [];
                    Object.values(data.errors || {}).forEach(function (fieldErrors) {
                        messages.push.apply(messages, fieldErrors);
                    });
                    showFormErrors(messages.length ? messages : ['Verifique os campos e tente novamente.']);
                    restoreBtn();
                    return;
                }
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                window.location.href = '{{ route($dashboardRoute::name('resources.index'), $resource) }}';
            }).catch(function () {
                showFormErrors(['Não foi possível salvar. Tente novamente.']);
                restoreBtn();
            });
        });
    }
</script>
<script>
    // Capa automática do vídeo (T152): sem ffmpeg no servidor, o frame é
    // capturado no próprio navegador (canvas) quando o vídeo é escolhido ou
    // arrastado, e enviado ao endpoint de capas. No editar, trocar o vídeo
    // regera a capa; capas manuais (./images/...) nunca são apagadas.
    (function () {
        var videoInput = document.getElementById('video_file');
        var coverInput = document.getElementById('cover');

        if (!videoInput || !coverInput) {
            return; // Formulário que não é o de Vídeos — nada a fazer.
        }

        var captureUrl = @js(route('admin.videos.cover'));
        var csrfMeta = document.querySelector('meta[name="csrf-token"]');
        var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

        var status = document.createElement('p');
        status.className = 'form-hint';
        status.setAttribute('data-cover-status', '');
        coverInput.insertAdjacentElement('afterend', status);

        var previewWrap = document.createElement('div');
        previewWrap.style.cssText = 'display:none; margin-top: 0.5rem; cursor: pointer;';
        previewWrap.title = 'Clique para ver a capa em tamanho maior';
        previewWrap.setAttribute('role', 'button');
        previewWrap.setAttribute('tabindex', '0');
        previewWrap.onclick = function () { openCoverLightbox(preview.src); };
        previewWrap.onkeydown = function (e) { if (e.key === 'Enter') { openCoverLightbox(preview.src); } };

        var preview = document.createElement('img');
        preview.alt = 'Pré-visualização da capa gerada';
        preview.loading = 'lazy';
        preview.style.cssText = 'max-width: 180px; max-height: 100px; object-fit: cover; border-radius: 0.5rem; border: 1px solid var(--border);';
        previewWrap.appendChild(preview);
        status.insertAdjacentElement('afterend', previewWrap);

        function showCover(url) {
            preview.src = url;
            previewWrap.style.display = 'inline-block';
        }

        function setStatus(message) {
            status.textContent = message;
        }

        if (coverInput.value) {
            showCover(coverInput.value);
        }

        function captureFrame(file) {
            return new Promise(function (resolve, reject) {
                var objectUrl = URL.createObjectURL(file);
                var video = document.createElement('video');
                var done = false;

                function finish(error, blob) {
                    if (done) {
                        return;
                    }
                    done = true;
                    URL.revokeObjectURL(objectUrl);
                    if (error) {
                        reject(error);
                    } else {
                        resolve(blob);
                    }
                }

                video.muted = true;
                video.playsInline = true;
                video.preload = 'auto';
                video.addEventListener('loadedmetadata', function () {
                    video.currentTime = Math.min(1, (video.duration || 2) / 2);
                });
                video.addEventListener('seeked', function () {
                    try {
                        var canvas = document.createElement('canvas');
                        canvas.width = video.videoWidth || 640;
                        canvas.height = video.videoHeight || 360;
                        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
                        canvas.toBlob(function (blob) {
                            if (blob) {
                                finish(null, blob);
                            } else {
                                finish(new Error('toBlob'));
                            }
                        }, 'image/jpeg', 0.85);
                    } catch (e) {
                        finish(e);
                    }
                });
                video.addEventListener('error', function () {
                    finish(new Error('load'));
                });
                setTimeout(function () {
                    finish(new Error('timeout'));
                }, 15000);
                video.src = objectUrl;
            });
        }

        function uploadCover(blob) {
            var data = new FormData();
            data.append('cover', blob, 'capa.jpg');
            data.append('previous_cover', coverInput.value || '');

            setStatus('Gerando capa a partir do vídeo…');

            return fetch(captureUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
                body: data,
            }).then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            }).then(function (payload) {
                coverInput.value = payload.url;
                showCover(payload.url);
                setStatus('Capa gerada automaticamente a partir de um frame do vídeo.');
            });
        }

        function handleVideoFile() {
            var file = videoInput.files && videoInput.files[0];

            if (!file || !file.type || file.type.indexOf('video/') !== 0) {
                return;
            }

            window.__videoCoverPending = true;

            captureFrame(file)
                .then(uploadCover)
                .catch(function () {
                    setStatus('Não foi possível gerar a capa automaticamente — preencha o campo Capa manualmente.');
                })
                .then(function () {
                    window.__videoCoverPending = false;
                });
        }

        videoInput.addEventListener('change', handleVideoFile);

        // Drop (T139) define input.files via DataTransfer, o que não dispara
        // `change` — escutamos o drop da dropzone também.
        var zone = videoInput.closest('.upload-dropzone');

        if (zone) {
            zone.addEventListener('drop', function () {
                setTimeout(handleVideoFile, 0);
            });
        }

        // Editar um vídeo já cadastrado sem capa: permite gerar a partir do
        // arquivo atual (o campo src guarda o caminho uploads/... do vídeo).
        var srcInput = document.getElementById('src');

        function currentVideoUrl() {
            if (!srcInput) {
                return null;
            }
            var value = srcInput.value.trim();
            return value.indexOf('uploads/') === 0 ? '/storage/' + value : null;
        }

        if (currentVideoUrl() && !coverInput.value) {
            var regenButton = document.createElement('button');
            regenButton.type = 'button';
            regenButton.className = 'btn btn-ghost';
            regenButton.style.marginTop = '0.5rem';
            regenButton.textContent = 'Gerar capa do vídeo atual';
            regenButton.addEventListener('click', function () {
                regenButton.disabled = true;
                window.__videoCoverPending = true;
                setStatus('Gerando capa a partir do vídeo…');

                fetch(currentVideoUrl())
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('HTTP ' + response.status);
                        }
                        return response.blob();
                    })
                    .then(captureFrame)
                    .then(uploadCover)
                    .catch(function () {
                        setStatus('Não foi possível gerar a capa automaticamente — preencha o campo Capa manualmente.');
                    })
                    .then(function () {
                        window.__videoCoverPending = false;
                        regenButton.disabled = false;
                    });
            });

            preview.insertAdjacentElement('afterend', regenButton);
        }
    })();
</script>

<!-- Lightbox para visualizar a capa do vídeo em tamanho maior -->
<div id="cover-lightbox" class="cover-lightbox-overlay" role="dialog" aria-modal="true" aria-label="Visualizar capa do vídeo" style="display: none;">
    <div class="cover-lightbox-content">
        <button type="button" class="cover-lightbox-close" onclick="closeCoverLightbox()" aria-label="Fechar">×</button>
        <img id="cover-lightbox-img" src="" alt="" class="cover-lightbox-image">
        <p id="cover-lightbox-caption" class="cover-lightbox-caption"></p>
    </div>
</div>

<script>
    function openCoverLightbox(src) {
        var overlay = document.getElementById('cover-lightbox');
        var img = document.getElementById('cover-lightbox-img');
        var cap = document.getElementById('cover-lightbox-caption');
        if (!overlay || !img) return;
        img.src = src;
        img.alt = 'Capa do vídeo';
        cap.textContent = 'Capa do vídeo';
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        overlay.focus();
    }

    function closeCoverLightbox() {
        var overlay = document.getElementById('cover-lightbox');
        if (!overlay) return;
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeCoverLightbox();
        }
    });

    document.getElementById('cover-lightbox')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeCoverLightbox();
        }
    });
</script>

<style>
    .cover-lightbox-overlay {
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

    .cover-lightbox-content {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: default;
    }

    .cover-lightbox-image {
        max-width: 100%;
        max-height: 75vh;
        object-fit: contain;
        border-radius: 0.5rem;
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
    }

    .cover-lightbox-caption {
        margin-top: 0.75rem;
        color: #fff;
        font-size: 0.9375rem;
        text-align: center;
        max-width: 80vw;
    }

    .cover-lightbox-close {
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

    .cover-lightbox-close:hover {
        background: rgba(0, 0, 0, 0.8);
    }
</style>

@endsection