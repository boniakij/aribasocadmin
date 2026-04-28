<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::orderByDesc('risk_score')->paginate(20);
        return view('agents.index', compact('agents'));
    }

    public function show(Agent $agent)
    {
        return view('agents.show', compact('agent'));
    }
}
