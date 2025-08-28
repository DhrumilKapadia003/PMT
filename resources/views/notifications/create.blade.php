@extends('brackets/admin-ui::admin.layout.default')

@section('title', 'Create Notification')

@section('body')
<div class="container mt-4">
    <h4>Create Notification</h4>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Notification Form -->
    <form action="{{ route('notifications.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Title:</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Message:</label>
            <textarea name="message" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label>Recipients:</label>
            <select name="recipients[]" id="recipients" class="form-control" multiple required>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Send Time:</label>
            <select name="send_time" class="form-control" required>
                <option value="immediately">Send Immediately</option>
                <option value="1_day_before">1 Day Before</option>
                <option value="1_week_before">1 Week Before</option>
                <option value="1_day_after">1 Day After</option>
            </select>
        </div>

        <div class="form-group">
            <label>Status:</label>
            <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" checked>
                <label class="custom-control-label" for="is_active">Active</label>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>

    <!-- Display Notifications Table -->
    <div class="mt-5">
        <h4>Existing Notifications</h4>
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Message</th>
                    <th>Recipients</th>
                    <th>Send Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($notifications as $notification)
                    <tr>
                        <td>{{ $notification->id }}</td>
                        <td>{{ $notification->title }}</td>
                        <td>{{ $notification->message }}</td>
                        <td>{{ $notification->recipients }}</td>
                        <td>{{ $notification->send_time }}</td>
                        <td>
                            <span class="badge {{ $notification->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $notification->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Select2 Initialization -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<script>
    $(document).ready(function() {
        $('#recipients').select2({
            placeholder: "Select roles",
            allowClear: true
        });
    });
</script>
@endsection
