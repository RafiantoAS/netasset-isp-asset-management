@props([
    'id' => 'viewModal',
    'eyebrow' => 'VIEW',
    'title' => 'View Details',
    'description' => 'View complete information.',
])

<dialog
    class="netasset-view-modal"
    id="{{ $id }}"
>
    <div class="netasset-view-modal__content">

        {{-- =====================================================
             HEADER
        ====================================================== --}}
        <header class="netasset-view-modal__header">
            <div>
                <p class="netasset-view-modal__eyebrow">
                    {{ $eyebrow }}
                </p>

                <h2 class="netasset-view-modal__title">
                    {{ $title }}
                </h2>

                <p class="netasset-view-modal__description">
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


        {{-- =====================================================
             BODY
        ====================================================== --}}
        <section class="netasset-view-modal__body">

            <div class="netasset-view-modal__detail-grid">
                {{ $slot }}
            </div>

        </section>


        {{-- =====================================================
             FOOTER
        ====================================================== --}}
        <footer class="netasset-view-modal__footer">

            <button
                type="button"
                class="netasset-modal__secondary-btn"
                data-modal-close="{{ $id }}"
            >
                Close
            </button>

        </footer>

    </div>
</dialog>
