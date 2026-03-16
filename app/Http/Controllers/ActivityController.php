<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function create(\Illuminate\Http\Request $request)
    {
        $subject = \App\Models\Subject::find($request->subject_id);
        return view('activities.create', compact('subject'));
    }

    public function store(Request $request)
    {
        Activity::create($request->all());
        return back()->with('success', 'Activity added!');
    }

    public function edit($id)
    {
        $activity = Activity::find($id);
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, $id)
    {
        $activity = Activity::find($id);
        $activity->update($request->all());
        return redirect('/subjects/' . $activity->subject_id)->with('success', 'Updated!');
    }

    public function destroy($id)
    {
        $activity = Activity::find($id);
        $subject_id = $activity->subject_id;
        $activity->delete();
        return redirect('/subjects/' . $subject_id)->with('success', 'Deleted!');
    }
}
