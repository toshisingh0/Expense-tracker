<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Lead;

class LeadController extends Controller
{

    public function index(){
      return Inertia::render('Leads/Index',['leads'=> auth()->user()->leads()->latest()->get(),]);
    }

    public function store(Request $request){
        $data = $request->validate([
         'name'=>'required|string|max:255',
         'email' => 'nullable|email|max:255',
         'phone'=> 'nullable|digits:10',
         'status' => 'required|in:New,Contacted,Won,Lost',
         'source' => 'required|in:Website,Call,Referral',
         'notes'=> 'nullable|string|max:1000',
        ]);

        $request->user()->leads()->create($data);

        return redirect()->route('leads.index');
    }

    public function update(Request $request, Lead $lead){
        abort_unless($lead->user_id === $request->user()->id, 403);
         $data = $request->validate([
         'name'=>'required|string|max:255',
         'email' => 'nullable|email|max:255',
         'phone'=> 'nullable|digits:10',
         'status' => 'required|in:New,Contacted,Won,Lost',
         'source' => 'required|in:Website,Call,Referral',
         'notes'=> 'nullable|string|max:1000',
        ]);
        $lead->update($data);
        return redirect()->route('leads.index');
    }

    public function destroy(Request $request, Lead $lead){
        abort_unless($lead->user_id === $request->user()->id,403);

        $lead->delete();

        return redirect()->route('leads.index');
    }
}
