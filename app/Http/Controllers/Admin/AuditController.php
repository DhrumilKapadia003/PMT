<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OwenIt\Auditing\Models\Audit;
use App\Models\User;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Audit::with(['user.roles']);

        if ($user->id != 1) {
            $query->where('user_id', $user->id);
        }

        // Apply event filter dynamically
        $allowedEvents = ['created', 'updated', 'deleted', 'restored'];
        if ($request->filled('event') && in_array($request->event, $allowedEvents)) {
            $query->where('event', $request->event);
        } else {
            $query->whereIn('event', $allowedEvents);
        }

        if ($request->filled('user_name')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('first_name', 'LIKE', '%' . $request->user_name . '%');
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('user.roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $audits = $query->latest()->paginate(10);
        return view('admin.audit.index', compact('audits'));
    }
}
