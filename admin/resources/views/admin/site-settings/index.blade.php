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

    @media (max-width: 640px) {
        .settings-savebar .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="page-header settings-page">
    <h1 class="page-title">Configurações do Site</h1>
    <p class="settings-description">Textos do topo da página inicial e formas de contato do site.</p>
</div>

<form id="site-settings-form" class="settings-page" action="{{ route('admin.site-settings.update') }}" method="POST">
    @csrf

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
                    type="text"
                    id="whatsapp_number"
                    name="whatsapp_number"
                    class="form-input @error('whatsapp_number') is-invalid @enderror"
                    value="{{ old('whatsapp_number', $fields['whatsapp_number']) }}"
                    maxlength="30"
                    inputmode="numeric"
                    placeholder="Ex.: 5511999999999"
                    aria-describedby="whatsapp_number-hint"
                >
                <p class="form-hint" id="whatsapp_number-hint">Somente números, com DDD + 55.</p>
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

        form.addEventListener('submit', function () {
            hasChanges = false;
            submitButton.disabled = true;
            submitButton.textContent = 'Salvando…';
        });

        window.addEventListener('beforeunload', function (event) {
            if (!hasChanges) {
                return;
            }
            event.preventDefault();
            event.returnValue = '';
        });
    });
</script>
@endpush