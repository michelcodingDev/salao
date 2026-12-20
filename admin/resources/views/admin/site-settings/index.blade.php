@extends('tyro-dashboard::layouts.app')

@section('title', 'Configurações do Site')

@push('styles')
<style>
    /* Página única de configurações — construída sobre os tokens e
       classes do design system do Tyro (nada de cores fixas). */
    .settings-page {
        max-width: 46rem;
    }

    .settings-description {
        margin-top: 0.375rem;
        font-size: 0.9375rem;
        color: var(--muted-foreground);
    }

    .settings-panel {
        margin-bottom: 1.25rem;
    }

    .settings-panel-title {
        font-size: 1.0625rem;
        font-weight: 600;
        color: var(--foreground);
    }

    .settings-panel-note {
        margin-top: 0.25rem;
        margin-bottom: 1.25rem;
        font-size: 0.875rem;
        color: var(--muted-foreground);
    }

    .settings-savebar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .settings-savebar-note {
        font-size: 0.875rem;
        color: var(--muted-foreground);
    }

    /* Vídeo atual do hero: miniatura + ações */
    .hero-video-current {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        margin-bottom: 0.875rem;
        padding: 0.625rem;
        border: 1px solid var(--border);
        border-radius: 0.5rem;
        background: var(--muted);
    }

    .hero-video-current video {
        width: 9.5rem;
        flex-shrink: 0;
        border-radius: 0.375rem;
        background: var(--foreground);
    }

    .hero-video-current-info {
        flex: 1;
        min-width: 0;
    }

    .hero-video-current-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--foreground);
        overflow-wrap: anywhere;
    }

    .hero-video-current-note {
        margin-top: 0.125rem;
        font-size: 0.8125rem;
        color: var(--muted-foreground);
    }

    .hero-video-delete {
        margin-top: 0.625rem;
    }

    @media (max-width: 640px) {
        .settings-savebar .btn {
            width: 100%;
            justify-content: center;
        }

        .hero-video-current {
            flex-direction: column;
            align-items: flex-start;
        }

        .hero-video-current video {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="page-header settings-page">
    <h1 class="page-title">Configurações do Site</h1>
    <p class="settings-description">Textos do topo da página inicial e formas de contato do site.</p>
</div>

<form id="site-settings-form" class="settings-page" action="{{ route('admin.site-settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Topo do site (Hero) --}}
    <section class="card settings-panel" aria-labelledby="settings-hero-title">
        <div class="card-body">
            <h2 class="settings-panel-title" id="settings-hero-title">Topo do site</h2>
            <p class="settings-panel-note">Frases em destaque logo no início da página inicial.</p>

            <div class="form-group">
                <label class="form-label" for="hero_title">Título</label>
                <input
                    type="text"
                    id="hero_title"
                    name="hero_title"
                    class="form-input @error('hero_title') is-invalid @enderror"
                    value="{{ old('hero_title', $fields['hero_title']) }}"
                    maxlength="255"
                    placeholder="Ex.: A festa perfeita tem pacote."
                    aria-describedby="hero_title-hint"
                >
                <p class="form-hint" id="hero_title-hint">Aparece em destaque no topo do site.</p>
                @error('hero_title')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="hero_lead">Texto de apoio</label>
                <textarea
                    id="hero_lead"
                    name="hero_lead"
                    class="form-textarea @error('hero_lead') is-invalid @enderror"
                    rows="3"
                    maxlength="1000"
                    placeholder="Ex.: Salão com jogos de mesas, buffet de frituras…"
                    aria-describedby="hero_lead-hint"
                >{{ old('hero_lead', $fields['hero_lead']) }}</textarea>
                <p class="form-hint" id="hero_lead-hint">Vem logo abaixo do título, em texto menor.</p>
                @error('hero_lead')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <span class="form-label" id="hero_video-label">Vídeo do hero</span>

                @if($heroVideoUrl)
                    <div class="hero-video-current">
                        <video src="{{ $heroVideoUrl }}" muted playsinline preload="metadata" tabindex="-1" aria-hidden="true"></video>
                        <div class="hero-video-current-info">
                            <p class="hero-video-current-name">{{ basename($heroVideoPath) }}</p>
                            <p class="hero-video-current-note">É este vídeo que toca no topo do site hoje.</p>
                            <button
                                type="submit"
                                name="hero_video_remove"
                                value="1"
                                class="btn btn-destructive btn-sm hero-video-delete"
                                onclick="return confirm('Remover o vídeo do hero? O site voltará a usar o vídeo padrão.')"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Deletar vídeo
                            </button>
                        </div>
                    </div>
                @else
                    <p class="form-hint" style="margin-bottom: 0.625rem;">Sem vídeo enviado — o hero usa o vídeo padrão do site.</p>
                @endif

                <div class="upload-dropzone" data-upload-dropzone>
                    <input
                        type="file"
                        name="hero_video_file"
                        id="hero_video_file"
                        class="upload-input @error('hero_video_file') is-invalid @enderror"
                        accept="video/mp4,video/webm"
                        aria-describedby="hero_video-hint"
                    >
                    <label for="hero_video_file" class="upload-dropzone-area">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0-4 4m4-4 4 4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg>
                        <span class="upload-title">Arraste o vídeo ou clique para enviar</span>
                        <span class="upload-hint" data-upload-filename data-default="Nenhum arquivo escolhido">Nenhum arquivo escolhido</span>
                    </label>
                </div>
                <p class="form-hint" id="hero_video-hint">MP4 ou WebM · até 100 MB · enviar um novo substitui o vídeo atual.</p>
                @error('hero_video_file')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    {{-- Contato --}}
    <section class="card settings-panel" aria-labelledby="settings-contact-title">
        <div class="card-body">
            <h2 class="settings-panel-title" id="settings-contact-title">Contato</h2>
            <p class="settings-panel-note">Como o visitante fala com o salão pelo site.</p>

            <div class="form-group">
                <label class="form-label" for="whatsapp_number">WhatsApp</label>
                <input
                    type="tel"
                    id="whatsapp_number"
                    name="whatsapp_number"
                    class="form-input @error('whatsapp_number') is-invalid @enderror"
                    value="{{ old('whatsapp_number', $fields['whatsapp_number']) }}"
                    maxlength="30"
                    inputmode="tel"
                    placeholder="Ex.: +55 16 99733-3500"
                    aria-describedby="whatsapp_number-hint"
                >
                <p class="form-hint" id="whatsapp_number-hint">Formato livre, ex.: +55 16 99733-3500 ou 5516997333500.</p>
                @error('whatsapp_number')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="whatsapp_message">Mensagem do WhatsApp</label>
                <textarea
                    id="whatsapp_message"
                    name="whatsapp_message"
                    class="form-textarea @error('whatsapp_message') is-invalid @enderror"
                    rows="3"
                    maxlength="1000"
                    placeholder="Ex.: Olá! Quero reservar um pacote para minha festa."
                    aria-describedby="whatsapp_message-hint"
                >{{ old('whatsapp_message', $fields['whatsapp_message']) }}</textarea>
                <p class="form-hint" id="whatsapp_message-hint">Mensagem pronta que o visitante envia ao chamar no WhatsApp.</p>
                @error('whatsapp_message')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-input @error('email') is-invalid @enderror"
                    value="{{ old('email', $fields['email']) }}"
                    maxlength="255"
                    placeholder="Ex.: eventos@salao.local"
                    aria-describedby="email-hint"
                >
                <p class="form-hint" id="email-hint">E-mail de contato exibido no site.</p>
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <div class="settings-savebar">
        <p class="settings-savebar-note">As alterações valem para o site assim que você salvar.</p>
        <button type="submit" id="site-settings-submit" class="btn btn-primary">Salvar alterações</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Estado do envio (evita duplo clique) + aviso de alterações não salvas.
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('site-settings-form');
        var submitButton = document.getElementById('site-settings-submit');
        var hasChanges = false;

        if (!form || !submitButton) {
            return;
        }

        form.addEventListener('input', function () {
            hasChanges = true;
        });

        form.addEventListener('change', function () {
            hasChanges = true;
        });

        form.addEventListener('submit', function () {
            hasChanges = false;
            submitButton.disabled = true;
            submitButton.textContent = 'Salvando…';
            // Spinner via CSS (.btn.loading::after) — mesmo padrão do login.
            submitButton.classList.add('loading');
        });

        window.addEventListener('beforeunload', function (event) {
            if (!hasChanges) {
                return;
            }
            event.preventDefault();
            event.returnValue = '';
        });

        // Dropzone do vídeo do hero (mesmo padrão dos uploads T139):
        // arrastar ou clicar, com validação de tipo no drop.
        var dropzone = form.querySelector('[data-upload-dropzone]');

        if (dropzone) {
            var input = dropzone.querySelector('input[type="file"]');
            var filename = dropzone.querySelector('[data-upload-filename]');

            function accepts(file) {
                var accept = (input.getAttribute('accept') || '')
                    .split(',')
                    .map(function (token) { return token.trim(); })
                    .filter(Boolean);

                if (!accept.length) {
                    return true;
                }

                return accept.some(function (token) {
                    return token.endsWith('/*')
                        ? file.type.startsWith(token.slice(0, -1))
                        : file.type === token;
                });
            }

            function syncFilename() {
                if (!filename) {
                    return;
                }
                filename.textContent = input.files && input.files.length
                    ? input.files[0].name
                    : filename.dataset.default;
            }

            if (input) {
                input.addEventListener('change', syncFilename);

                ['dragenter', 'dragover'].forEach(function (eventName) {
                    dropzone.addEventListener(eventName, function (event) {
                        event.preventDefault();
                        dropzone.classList.add('is-dragover');
                    });
                });

                ['dragleave', 'drop'].forEach(function (eventName) {
                    dropzone.addEventListener(eventName, function (event) {
                        event.preventDefault();
                        dropzone.classList.remove('is-dragover');
                    });
                });

                dropzone.addEventListener('drop', function (event) {
                    var files = Array.from(event.dataTransfer.files || []).filter(accepts);
                    if (!files.length) {
                        return;
                    }
                    var transfer = new DataTransfer();
                    files.forEach(function (file) { transfer.items.add(file); });
                    input.files = transfer.files;
                    syncFilename();
                    hasChanges = true;
                });

                syncFilename();
            }
        }
    });
</script>
@endpush