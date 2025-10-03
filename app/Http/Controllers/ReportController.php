<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportRequest;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(ReportRequest $request)
    {
        $user = $request->user();

        $report = Report::create([
            'reporter_id' => $user->id,
            'reported_id' => $request->input('reported_id'),
            'category' => $request->input('category'),
            'details' => $request->input('details'),
        ]);

        return response()->json(['report' => $report], 201);
    }
}
