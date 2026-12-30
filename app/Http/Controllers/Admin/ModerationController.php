<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ModerationController extends Controller
{
    public function close(Request $request, Opportunity $opportunity): Response
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $opportunity, $data) {
            $opportunity->update(['status' => 'closed']);
            ActivityLog::record($request->user(), 'admin.opportunity_closed', $opportunity, $data);
        });

        return response()->noContent();
    }
}
