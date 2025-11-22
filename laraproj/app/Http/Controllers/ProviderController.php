<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProviderController extends Controller
{
    public function index()
    {
        return view('admin.providers.index');
    }

    public function list(Request $request)
    {
        $query = Provider::with('services');

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $providers = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $providers
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:providers,email',
            'phone' => 'nullable|max:15',
            'specialty' => 'required|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 400);
        }

        $provider = Provider::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Provider created successfully',
            'data' => $provider
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $provider = Provider::find($id);

        if (!$provider) {
            return response()->json([
                'success' => false,
                'error' => 'Provider not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:providers,email,' . $id,
            'phone' => 'nullable|max:15',
            'specialty' => 'required|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 400);
        }

        $provider->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Provider updated successfully',
            'data' => $provider
        ]);
    }

    public function destroy($id)
    {
        $provider = Provider::find($id);

        if (!$provider) {
            return response()->json([
                'success' => false,
                'error' => 'Provider not found'
            ], 404);
        }

        $provider->delete();

        return response()->json([
            'success' => true,
            'message' => 'Provider deleted successfully'
        ]);
    }

    public function getServices($id)
    {
        $provider = Provider::with('services')->find($id);

        if (!$provider) {
            return response()->json([
                'success' => false,
                'error' => 'Provider not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $provider->services
        ]);
    }

    public function linkService(Request $request, $id)
    {
        $provider = Provider::find($id);

        if (!$provider) {
            return response()->json([
                'success' => false,
                'error' => 'Provider not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'service_id' => 'required|exists:services,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 400);
        }

        // Check if already linked
        if ($provider->services()->where('service_id', $request->service_id)->exists()) {
            return response()->json([
                'success' => false,
                'error' => 'Service already linked to this provider'
            ], 409);
        }

        $provider->services()->attach($request->service_id);

        return response()->json([
            'success' => true,
            'message' => 'Service linked successfully'
        ], 201);
    }

    public function unlinkService($providerId, $serviceId)
    {
        $provider = Provider::find($providerId);

        if (!$provider) {
            return response()->json([
                'success' => false,
                'error' => 'Provider not found'
            ], 404);
        }

        $provider->services()->detach($serviceId);

        return response()->json([
            'success' => true,
            'message' => 'Service unlinked successfully'
        ]);
    }

    public function linkMultipleServices(Request $request, $id)
    {
        $provider = Provider::find($id);

        if (!$provider) {
            return response()->json([
                'success' => false,
                'error' => 'Provider not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'service_ids' => 'required|array',
            'service_ids.*' => 'exists:services,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 400);
        }

        // Sync services (this will remove old ones and add new ones)
        $provider->services()->sync($request->service_ids);

        return response()->json([
            'success' => true,
            'message' => 'Services linked successfully'
        ]);
    }
}
