<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAudit;

class AuditController extends Controller
{
    public function index()
    {
        $audits = AdminAudit::with('admin')
            ->latest()
            ->paginate(50);

        return view('admin.audits.index', compact('audits'));
    }
}
