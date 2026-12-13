<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        if($request->filled('action')){
            $query->where('action', $request->action);
        }

        if($request->filled('user_id')){
            $query->where('user_id', $request->user_id);
        }

        if($request->filled('search')){
            $q = $request->search;
            $query->where(fn($qb) => $qb->where('description','like',"%$q%")
                ->orWhere('model','like',"%$q%"));
        }

        if($request->filled('tanggal')){
            $query->whereDate('created_at', $request->tanggal);
        }

        $logs = $query->latest()->paginate(30)->withQueryString();
        $users = \App\Models\User::orderBy('name')->get();

        return view('admin.activity-logs.index', compact('logs','users'));
    }
}
