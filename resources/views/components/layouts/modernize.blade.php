<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modernize Free</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/mystyles.css') }}" />

    <!-- CKEditor Classic (Stable & Simple) -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

</head>


<body>
    <div>
        @auth
        <x-app.main>
            {{ $slot }}
        </x-app.main>
        @else
        {{ $slot }}
        @endauth
    </div>

    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>


    <!-- Script -->
    <script>
        document.addEventListener('livewire:init', () => {

            Livewire.on('toast-auto-hide', () => {

                setTimeout(() => {
                    Livewire.dispatch('hideToast');
                }, 3000);
            });
        });
    </script>

    <!-- Popover -->
    <script>
        document.addEventListener('livewire:navigated', initPopover);
        document.addEventListener('livewire:updated', initPopover);

        function initPopover() {
            const popovers = document.querySelectorAll('[data-bs-toggle="popover"]');
            popovers.forEach(pop => {
                new bootstrap.Popover(pop);
            });
        }
    </script>

    <!-- CKEditor -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('init-ckeditor', () => {
                initCk();
            });
        });

        function initCk() {
            const textarea = document.querySelector('#editor_description');

            if (!textarea) {
                setTimeout(initCk, 200);
                return;
            }

            if (textarea.classList.contains('ck-initialized')) return;

            ClassicEditor.create(textarea)
                .then(editor => {
                    textarea.classList.add('ck-initialized');

                    editor.model.document.on('change:data', () => {
                        textarea.value = editor.getData();
                        textarea.dispatchEvent(new Event('input'));
                    });
                })
                .catch(error => console.error(error));
        }
    </script>


</body>

</html>