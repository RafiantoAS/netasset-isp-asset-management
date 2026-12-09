
@props([
    'id' => 'deleteModal',
    'title' => 'Delete Asset',
    'description' => 'Permanently remove this asset from the system.',
    'target' => 'Asset',
    'targetLabel' => 'Asset',
    'confirmText' => 'Delete',
    'formId' => null,
    'formAction' => null,
    'formMethod' => 'DELETE',
])

<dialog
    class="netasset-delete-modal"
    id="{{ $id }}"
>
    <div class="netasset-delete-modal__content">

        {{-- HEADER --}}
        <header class="netasset-delete-modal__header">
            <div>
                <h2 class="netasset-delete-modal__title">
                    {{ $title }}
                </h2>

                <p class="netasset-delete-modal__description">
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
        <section class="netasset-delete-modal__body">
            <div class="netasset-delete-modal__warning">

                <h3 class="netasset-delete-modal__warning-title">
                    Warning
                </h3>

                <p class="netasset-delete-modal__warning-text">
                    You are about to delete the following
                    {{ strtolower($targetLabel) }}:
                </p>

                <div
                    class="netasset-delete-modal__target"
                    data-delete-target
                >
                    {{ $target }}
                </div>

                <p class="netasset-delete-modal__warning-description">
                    This action may permanently remove the
                    {{ strtolower($targetLabel) }}
                    and its related information from the system.
                </p>

            </div>

            <div class="netasset-delete-modal__confirm-note">
                Please confirm that you want to continue.
                This action cannot be undone.
            </div>
        </section>

        {{-- FOOTER / DELETE FORM --}}
        @if ($formId)
            @php
                $method = strtoupper($formMethod);
                $spoofMethod = in_array($method, ['PUT', 'PATCH', 'DELETE']);
            @endphp

            <form
                id="{{ $formId }}"
                method="POST"
                action="{{ $formAction ?? '' }}"
            >
                @csrf

                @if ($spoofMethod)
                    @method($method)
                @endif

                <footer class="netasset-delete-modal__footer">
                    <button
                        type="button"
                        class="netasset-delete-modal__cancel"
                        data-modal-close="{{ $id }}"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="netasset-delete-modal__confirm"
                    >
                        {{ $confirmText }}
                    </button>
                </footer>
            </form>
        @else
            <footer class="netasset-delete-modal__footer">
                <button
                    type="button"
                    class="netasset-delete-modal__cancel"
                    data-modal-close="{{ $id }}"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    class="netasset-delete-modal__confirm"
                >
                    {{ $confirmText }}
                </button>
            </footer>
        @endif

    </div>
</dialog>
