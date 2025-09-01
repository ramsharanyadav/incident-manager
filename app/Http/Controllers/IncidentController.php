<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncidentController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Incident::where('user_id', Auth::id());

        if ($request->ajax()) {
            if ($request->incident_id) {
                $query->where('incident_id', 'like', '%' . $request->incident_id . '%');
            }
            $incidents = $query->latest()->get();

            return view('incidents.partial_list', compact('incidents'))->render();
        }

        $incidents = $query->latest()->get();
        return view('incidents.index', compact('incidents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('incidents.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:Individual,Enterprise,Government',
            'incident_details' => 'required|string',
            'priority' => 'required|in:High,Medium,Low',
        ]);

        Incident::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'reporter_name' => Auth::user()->full_name,
            'incident_details' => $request->incident_details,
            'priority' => $request->priority
        ]);

        return redirect()->route('incidents.index')->with('success', 'Incident created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Incident $incident)
    {
        $this->authorize('view', $incident);
        return view('incidents.show', compact('incident'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Incident $incident)
    {
        $this->authorize('update', $incident);
        return view('incidents.edit', compact('incident'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Incident $incident)
    {
        $this->authorize('update', $incident);

        $request->validate([
            'incident_details' => 'required|string',
            'priority' => 'required|in:High,Medium,Low',
            'status' => 'required|in:Open,In progress,Closed',
        ]);

        $incident->update($request->only(['incident_details', 'priority', 'status']));

        return redirect()->route('incidents.index')->with('success', 'Incident updated successfully.');
    }

}
