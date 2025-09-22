<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceStoreRequest;
use App\Http\Requests\ServiceUpdateRequest;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $q = Service::query();

        if ($s = $request->get('search')) {
            $q->where(function($w) use ($s){
                $w->where('name','like',"%$s%")
                  ->orWhere('category','like',"%$s%");
            });
        }
        if (!is_null($request->get('active'))) {
            $q->where('is_active', (bool)$request->get('active'));
        }

        $services = $q->latest()->paginate(20);
        return view('services.index', compact('services'));
    }

    public function store(ServiceStoreRequest $request)
    {
        Service::create($request->validated());
        return back()->with('status','Service created.');
    }

    public function update(ServiceUpdateRequest $request, Service $service)
    {
        $service->update($request->validated());
        return back()->with('status','Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('status','Service deleted.');
    }

    public function toggle(Service $service)
    {
        $service->update(['is_active' => ! $service->is_active]);
        return back()->with('status','Service status toggled.');
    }
}
