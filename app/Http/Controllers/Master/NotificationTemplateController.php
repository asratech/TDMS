<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use Illuminate\Http\Request;

class NotificationTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $templates = NotificationTemplate::latest()->paginate(15);
        return view('master.notification-templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master.notification-templates.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'template' => 'required|string',
            'variables' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $data = $request->only(['name', 'type', 'title', 'template', 'is_active']);

        // Handle variables array
        if ($request->has('variables') && is_array($request->variables)) {
            $data['variables'] = array_filter($request->variables);
        } else {
            $data['variables'] = [];
        }

        NotificationTemplate::create($data);

        return redirect()->route('master.notification-templates.index')
            ->with('success', 'Template notifikasi berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(NotificationTemplate $notificationTemplate)
    {
        return view('master.notification-templates.show', compact('notificationTemplate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NotificationTemplate $notificationTemplate)
    {
        return view('master.notification-templates.edit', compact('notificationTemplate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NotificationTemplate $notificationTemplate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'template' => 'required|string',
            'variables' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $data = $request->only(['name', 'type', 'title', 'template', 'is_active']);

        // Handle variables array
        if ($request->has('variables') && is_array($request->variables)) {
            $data['variables'] = array_filter($request->variables);
        } else {
            $data['variables'] = [];
        }

        $notificationTemplate->update($data);

        return redirect()->route('master.notification-templates.index')
            ->with('success', 'Template notifikasi berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NotificationTemplate $notificationTemplate)
    {
        $notificationTemplate->delete();

        return redirect()->route('master.notification-templates.index')
            ->with('success', 'Template notifikasi berhasil dihapus.');
    }
}
