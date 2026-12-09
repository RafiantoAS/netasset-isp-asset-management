
@props([
    'id' => 'formModal',
    'eyebrow' => 'CREATE',
    'title' => 'Add Asset',
    'description' => 'Add a new asset to the system.',
    'formId' => 'assetForm',
    'formAction' => '',
    'formMethod' => 'POST',
    'submitText' => 'Save',
])

@php
    $method = strtoupper($formMethod);
    $spoofMethod = in_array($method, ['PUT', 'PATCH', 'DELETE']);
@endphp

<dialog
    class="netasset-form-modal"
    id="{{ $id }}"
>
    <div class="netasset-form-modal__content">

        {{-- HEADER --}}
        <header class="netasset-form-modal__header">
            <div>
                <p class="netasset-form-modal__eyebrow">
                    {{ $eyebrow }}
                </p>

                <h2 class="netasset-form-modal__title">
                    {{ $title }}
                </h2>

                <p class="netasset-form-modal__description">
                    {{ $description }}
                </p>
            </div>

            <button
                type="button"
                class="netasset-modal__close"
                data-modal-close="{{ $id }}"
                aria-label="Close"
            >
                &times;
            </button>
        </header>

        {{-- BODY --}}
        <section class="netasset-form-modal__body">
            <form
                id="{{ $formId }}"
                action="{{ $formAction }}"
                method="POST"
            >
                @csrf

                @if ($spoofMethod)
                    @method($method)
                @endif

                <div class="netasset-form-modal__grid">
                    {{ $slot }}
                </div>
            </form>
        </section>

        {{-- FOOTER --}}
        <footer class="netasset-form-modal__footer">
            <button
                type="button"
                class="netasset-modal__secondary-btn"
                data-modal-close="{{ $id }}"
            >
                Cancel
            </button>

            <button
                type="submit"
                form="{{ $formId }}"
                class="netasset-modal__primary-btn"
            >
                {{ $submitText }}
            </button>
        </footer>

    </div>
</dialog>
