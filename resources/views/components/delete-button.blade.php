@props([
    'action' => '',
    'label' => '',
    'class' => '',
    // SweetAlert2 text props
    'title' => 'Are you sure?',
    'message' => 'This action cannot be undone.',
    'confirmText' => 'Yes, delete it!',
])

<form action="{{ $action }}" method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="button" class="{{ $class }} delete-btn" data-title="{{ $title }}"
        data-message="{{ $message }}" data-confirm="{{ $confirmText }}">
        <i class="fas fa-trash-alt"></i>
    </button>
</form>

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {

            document.querySelectorAll(".delete-btn").forEach(btn => {
                btn.addEventListener("click", function() {

                    let form = this.closest("form");

                    Swal.fire({
                        title: this.dataset.title,
                        text: this.dataset.message,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: this.dataset.confirm,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

        });
    </script>
@endpush
