<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    function index()
    {
        $jobs = Job::all();
        return view('jobs.index', compact('jobs'));
    }

    function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'company' => 'required',
            'location' => 'required',
            'salary' => 'required'
        ]);

        Job::create($request->only(['title', 'company', 'location', 'salary']));

        return redirect()->route('jobs.index')->with('success', 'Job created');
    }

    function update(Request $request, Job $job)
    {
        $request->validate([
            'title' => 'required',
            'company' => 'required',
            'location' => 'required',
            'salary' => 'required'
        ]);

        $job->update($request->only([
            'title',
            'company',
            'location',
            'salary'
        ]));

        return redirect()->route('jobs.index');
    }

    function destroy(Job $job)
    {
        $job->delete();
        return redirect()->route('jobs.index');
    }
}
