<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\AuditExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use OwenIt\Auditing\Models\Audit;

class AuditExportController extends Controller
{
    // Export CSV
    public function exportCSV(Request $request)
    {
        return Excel::download(new AuditExport($request), 'audit_logs.csv');
    }


    // // Export PDF
    // public function exportPDF()
    // {
    //     $audits = Audit::with('user')->latest()->get();

    //     $pdf = PDF::loadView('admin.audit.pdf', compact('audits'));
    //     return $pdf->download('audit_logs.pdf');
    // }
}
