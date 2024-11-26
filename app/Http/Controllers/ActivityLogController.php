<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Carbon;

class ActivityLogController extends Controller
{
    public function index()
    {
        $activity = ActivityLog::latest('created_at')->get();
        return view('activities.activity_log', compact('activity'));
    }

    public function handleClientActivityLogs()
    {
        // $activity = ActivityLog::latest('created_at')->get();
        $userId = \Auth::user()->id;
        $activity =  \DB::select("select user_id, user_name, message, created_at from activity_logs where user_id = any(select id from users where id = $userId) or user_id = any(select user_id from client_users where client_id = $userId) ORDER BY created_at DESC");
        // dd($activity);   
        return view('activities.client_activity_log', compact('activity'));
    }

    public function handleNotifications(Request $request)
    {
        if (Auth::user()->role_id == 1) {
            $userId = Auth::user()->id;

            if ($userId) {
                $isread_notification = ActivityLog::where('activity_logs.user_id', $userId)
                    ->where('activity_logs.is_read', 1)
                    ->join('users', 'activity_logs.user_id', '=', 'users.id')
                    ->select('activity_logs.*', 'users.avatar')
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->get();

                $unread_notification = ActivityLog::where('activity_logs.user_id', '!=', $userId)
                    ->where('activity_logs.is_read', 0)
                    ->join('users', 'activity_logs.user_id', '=', 'users.id')
                    ->select('activity_logs.*', 'users.avatar')
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->get();
                // dump($unread_notification);
            }
            return response()->json([
                'success' => true,
                'read_count' => $isread_notification,
                'unread_count' => $unread_notification,
            ]);
        } elseif (Auth::user()->role_id == 2) {
            $userId = Auth::user()->id;
            if ($userId) {
                $isread_notification = ActivityLog::where('activity_logs.user_id', '!=', 'users.id')
                    ->where('activity_logs.is_read', 1)
                    ->where('users.role_id', '!=', 1)
                    ->join('users', 'activity_logs.user_id', '=', 'users.id')
                    ->select('activity_logs.*', 'users.avatar')
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->get();

                $unread_notification = \DB::select("
                                        SELECT activity_logs.user_id, users.name AS user_name, users.avatar, activity_logs.message, activity_logs.created_at
                                        FROM activity_logs
                                        LEFT JOIN users ON activity_logs.user_id = users.id
                                        WHERE activity_logs.user_id = ANY(SELECT user_id FROM client_users WHERE client_id = $userId)                                    
                                        ORDER BY activity_logs.created_at DESC
                                    ");
                // dd($unread_notification);
            }
            return response()->json([
                'success' => true,
                'read_count' => $isread_notification,
                'unread_count' => $unread_notification,
            ]);
        } else {
            $userId = Auth::user()->id;
            if ($userId) {
                $isread_notification = ActivityLog::where('activity_logs.user_id', $userId)
                    ->where('activity_logs.is_read', 1)
                    ->join('users', 'activity_logs.user_id', '=', 'users.id')
                    ->select('activity_logs.*', 'users.avatar')
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->get();

                $unread_notification = ActivityLog::where('activity_logs.user_id', $userId)
                    ->where('activity_logs.is_read', 0)
                    ->join('users', 'activity_logs.user_id', '=', 'users.id')
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->select('activity_logs.*', 'users.avatar')
                    ->get();
            }
            return response()->json([
                'success' => true,
                'read_count' => $isread_notification,
                'unread_count' => $unread_notification,
            ]);
        }
    }

    public function markAllAsRead(Request $request)
    {
        if (Auth::user()->role_id == 1) {
            $userId = Auth::user()->id;
            if ($userId) {
                $markallasread = ActivityLog::whereNotIn('user_id', [$userId])
                    ->update(['is_read' => 1]);
            }
            return response()->json([
                'success' => true,
                'mark_as_all_read_count' => $markallasread,
            ]);
        } elseif (Auth::user()->role_id == 2) {
            $userId = Auth::user()->id;
            if ($userId) {
                $markallasread = ActivityLog::whereNotIn('user_id', [$userId])
                    ->update(['is_read' => 1]);
            }
            return response()->json([
                'success' => true,
                'mark_as_all_read_count' => $markallasread,
            ]);
        } else {
            $userId = Auth::user()->id;
            if ($userId) {
                $markallasread = ActivityLog::whereIn('user_id', [$userId])
                    ->update(['is_read' => 1]);
            }
            return response()->json([
                'success' => true,
                'mark_as_all_read_count' => $markallasread,
            ]);
        }
    }

    public function viewAllNotifications(Request $request)
    {
        if (Auth::user()->role_id == 1) {
            $userId = Auth::user()->id;
            if ($userId) {
                // $notifications = ActivityLog::where('activity_logs.user_id',, $userId)
                //     ->orderBy('activity_logs.created_at', 'DESC')
                //     ->get();
                $startOfWeek = Carbon::now()->startOfWeek();
                $endOfWeek = Carbon::now()->endOfWeek();
                $notifications = ActivityLog::where('activity_logs.user_id', '!=', $userId)
                    ->whereBetween('activity_logs.created_at', [$startOfWeek, $endOfWeek])
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->get();
                // dd($notifications);
            }
        } elseif (Auth::user()->role_id == 2) {
            $userId = Auth::user()->id;
            if ($userId) {
                $startOfWeek = Carbon::now()->startOfWeek();
                $endOfWeek = Carbon::now()->endOfWeek();
                $notifications = ActivityLog::where('activity_logs.user_id', $userId)
                    ->whereBetween('activity_logs.created_at', [$startOfWeek, $endOfWeek])
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->get();
            }
        } else {
            $userId = Auth::user()->id;
            if ($userId) {
                $startOfWeek = Carbon::now()->startOfWeek();
                $endOfWeek = Carbon::now()->endOfWeek();
                $notifications = ActivityLog::where('activity_logs.user_id', $userId)
                    ->whereBetween('activity_logs.created_at', [$startOfWeek, $endOfWeek])
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->get();
            }
        }
        return view('notifications.view-all-notifications', compact('notifications'));
    }
}
