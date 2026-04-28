<?php

namespace App\Http\Controllers;

use App\Models\Playbook;
use App\Models\Ticket;
use App\Services\PlaybookService;
use Illuminate\Http\Request;

class PlaybookController extends Controller
{
    protected PlaybookService $playbookService;

    public function __construct(PlaybookService $playbookService)
    {
        $this->playbookService = $playbookService;
    }

    public function index()
    {
        $playbooks = Playbook::all();
        return view('playbooks.index', compact('playbooks'));
    }

    public function create()
    {
        return view('playbooks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'actions_json' => 'required|json'
        ]);

        Playbook::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'actions_json' => json_decode($validated['actions_json'], true),
            'enabled' => true
        ]);

        return redirect()->route('playbooks.index');
    }

    public function run(Request $request, Playbook $playbook)
    {
        $request->validate(['ticket_id' => 'required|exists:tickets,id']);
        $ticket = Ticket::findOrFail($request->ticket_id);

        $run = $this->playbookService->run($playbook, $ticket);

        return back()->with('success', "Playbook executed: {$run->status}");
    }
}
