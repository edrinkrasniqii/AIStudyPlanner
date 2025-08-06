<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\StudyLog;
use Carbon\Carbon;

class InsightsController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Tasks completed per day
        $dailyStats = DB::table('study_logs')
            ->selectRaw('DATE(completed_at) as date, COUNT(*) as count')
            ->where('user_id', $userId)
            ->groupByRaw('DATE(completed_at)')
            ->orderBy('date')
            ->get();

        // Productivity by hour
        $hourlyStats = DB::table('study_logs')
            ->selectRaw('HOUR(completed_at) as hour, COUNT(*) as count')
            ->where('user_id', $userId)
            ->groupByRaw('HOUR(completed_at)')
            ->orderBy('hour')
            ->get();

        // Detect top productivity hours
        $hourCounts = $hourlyStats->pluck('count', 'hour');
        $topHours = $hourCounts->sortDesc()->keys()->take(3)->sort()->values();

        if ($topHours->isNotEmpty()) {
            $recommendation = 'You seem most productive between ' . $topHours->first() . ':00 and ' . ($topHours->last() + 1) . ':00. Try planning your sessions in this range.';
        } else {
            $recommendation = 'Not enough data yet to recommend optimal study hours.';
        }

        $pacingStyle = $this->pacingAnalysis();

        // ✅ Call pacing analysis
        $pacingStyle = $this->pacingAnalysis();

        return view('insights.index', compact('dailyStats', 'hourlyStats', 'recommendation', 'pacingStyle'));
    }

    public function pacingAnalysis()
    {
        $userId = auth()->id();

        $logs = DB::table('study_logs')
            ->join('tasks', 'study_logs.task_id', '=', 'tasks.id')
            ->where('study_logs.user_id', $userId)
            ->select('tasks.created_at', 'tasks.due_date', 'study_logs.completed_at')
            ->get();

        if ($logs->isEmpty()) {
            return "Insufficient data to analyze pacing.";
        }

        $totalTasks = $logs->count();
        $avgCompletionTime = 0;
        $lastMinuteCount = 0;
        $earlyCount = 0;
        $shortSessionCount = 0;

        foreach ($logs as $log) {
            $created = Carbon::parse($log->created_at);
            $completed = Carbon::parse($log->completed_at);
            $due = $log->due_date ? Carbon::parse($log->due_date) : null;

            $completionTime = $created->diffInHours($completed);
            $avgCompletionTime += $completionTime;

            if ($completionTime <= 48) {
                $shortSessionCount++;
            }

            if ($due) {
                $hoursBeforeDue = $completed->diffInHours($due, false);
                if ($hoursBeforeDue <= 6) {
                    $lastMinuteCount++;
                } elseif ($hoursBeforeDue > 24) {
                    $earlyCount++;
                }
            }
        }

        $avgCompletionTime = $avgCompletionTime / $totalTasks;

        // Classification logic
        if ($lastMinuteCount >= $totalTasks * 0.5) {
            return "Last-Minute Cruncher";
        } elseif ($shortSessionCount >= $totalTasks * 0.6 && $avgCompletionTime < 48) {
            return "Frequent Short Sessions";
        } elseif ($earlyCount >= $totalTasks * 0.5) {
            return "Balanced Planner";
        } else {
            return "Slow-Paced or Inconsistent";
        }
    }
}
