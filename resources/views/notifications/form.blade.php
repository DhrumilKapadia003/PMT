@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Notification Center'))

@section('body')
    <div class="container">
        <h2>Send Notification</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('notifications.send') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Notification Title</label>
                <input type="text" class="form-control" name="title" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Notification Description</label>
                <textarea class="form-control" name="description" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Recipient</label>
                <select class="form-control" name="recipient" id="recipientDropdown">
                    <option value="">Select to Send</option>
                    <option value="all">All Admins</option>
                    <option value="selected">Selected</option>
                </select>
            </div>

            <!-- Multi-Select Dropdown for Selected Users -->
            <div class="mb-3" id="userSelection" style="display: none;">
                <label class="form-label">Select Admin Users</label>
                <select class="form-control" name="selected_users[]" id="adminUserSelect" multiple>
                    @foreach (Brackets\AdminAuth\Models\AdminUser::all() as $user)
                        <option value="{{ $user->id }}">{{ $user->first_name }} {{ $user->last_name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Send Notification</button>
        </form>
    </div>
@endsection

@section('bottom-scripts')
    <!-- Include jQuery & Select2 -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
    $(document).ready(function () {
        // Initialize Select2
        $('#adminUserSelect').select2({
            placeholder: "Select Admin Users",
            allowClear: true,
            width: '100%'
        });

        // Toggle the user selection field based on dropdown selection
        $('#recipientDropdown').on('change', function () {
            if ($(this).val() === 'selected') {
                $('#userSelection').fadeIn(); // Show smoothly
            } else {
                $('#userSelection').fadeOut(); // Hide smoothly
                $('#adminUserSelect').val(null).trigger('change'); // Clear selection
            }
        });
    });
</script>
@endsection
