<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class LogActivityController extends Controller
{
    Public Function index()
    {
        
    }

    Public Function show()
    {
        $logs = ActivityLog::latest()->with('user')->get();
        return Inertia::render('LogActivity',[
            'data'=>$logs,
        ]);
    }
}
