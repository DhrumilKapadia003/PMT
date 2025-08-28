@extends('brackets/admin-ui::admin.layout.default')

@section('title', 'Notification Settings')

@section('body')
<div class="container mt-4">
    <h4>Notification Settings</h4>

    <a href="{{ route('notifications.create') }}" class="btn btn-primary mb-4">Create Notification</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Message</th>
                <th>Send Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @foreach($notifications as $notification)
            <tr>
                <td>{{ $notification->title }}</td>
                <td>{{ $notification->message }}</td>
                <td>{{ $notification->send_time }}</td>
                <td>
                    <span class="badge {{ $notification->is_active ? 'bg-success' : 'bg-danger' }}">
                        {{ $notification->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
