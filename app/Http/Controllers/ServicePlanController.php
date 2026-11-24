<?php

namespace App\Http\Controllers;

use App\Exceptions\AssistantUnavailableException;
use App\Models\ServicePlan;
use App\Services\CareerAssistant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServicePlanController extends Controller
{
    public function index(Request $request): View
    {
        return view('service-plans.index', [
            'servicePlans' => $request->user()->servicePlans()->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('service-plans.create', [
            'serviceTypes' => ServicePlan::SERVICE_TYPES,
            // The school rarely changes, so prefill it from the guru's previous RPL.
            'lastSchoolName' => $request->user()->servicePlans()->whereNotNull('school_name')->latest()->value('school_name'),
        ]);
    }

    public function store(Request $request, CareerAssistant $assistant): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'topic' => ['required', 'string', 'max:150'],
            'service_type' => ['required', Rule::in(array_keys(ServicePlan::SERVICE_TYPES))],
            'class_level' => ['required', 'string', 'max:50'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:180'],
            'method' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $content = $assistant->draftServicePlan($validated);
        } catch (AssistantUnavailableException $exception) {
            return back()->withInput()->withErrors(['ai' => $exception->getMessage()]);
        }

        $servicePlan = $request->user()->servicePlans()->create([...$validated, 'content' => $content]);

        return redirect()->route('service-plans.show', $servicePlan)
            ->with('status', 'Draf RPL berhasil dibuat. Tinjau dan sesuaikan sebelum digunakan.');
    }

    public function show(Request $request, ServicePlan $servicePlan): View
    {
        $this->ensureOwner($request, $servicePlan);

        return view('service-plans.show', ['servicePlan' => $servicePlan]);
    }

    public function edit(Request $request, ServicePlan $servicePlan): View
    {
        $this->ensureOwner($request, $servicePlan);

        return view('service-plans.edit', ['servicePlan' => $servicePlan]);
    }

    public function update(Request $request, ServicePlan $servicePlan): RedirectResponse
    {
        $this->ensureOwner($request, $servicePlan);

        $servicePlan->update($request->validate([
            'topic' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string', 'max:60000'],
        ]));

        return redirect()->route('service-plans.show', $servicePlan)->with('status', 'RPL tersimpan.');
    }

    public function destroy(Request $request, ServicePlan $servicePlan): RedirectResponse
    {
        $this->ensureOwner($request, $servicePlan);

        $servicePlan->delete();

        return redirect()->route('service-plans.index')->with('status', 'RPL dihapus.');
    }

    private function ensureOwner(Request $request, ServicePlan $servicePlan): void
    {
        abort_unless($servicePlan->user_id === $request->user()->id, 404);
    }
}
