<?php

namespace App\Http\Controllers;

use App\Models\Info;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ✅ Make sure you extend the base Controller
class CvController extends Controller  // 👈 THIS IS CRITICAL
{
    public function __construct()
    {
        $this->middleware('auth'); // Now this will work!
    }

    // Show dropdown to admin
    public function index()
    {
        $user = Auth::user();

        if ($user->email !== 'admin@gmail.com') {
            abort(403, 'You are not authorized to access this page.');
        }

        $users = Info::all(); // Get all people for dropdown

        return view('cv.admin', compact('users'));
    }

    // Return specific person's CV in JSON
    public function json($id)
    {
        $user = Auth::user();

        if ($user->email !== 'admin@gmail.com') {
            abort(403, 'Unauthorized action.');
        }

        $info = Info::findOrFail($id);

        return response()->json([
            'id' => $info->id,
            'name' => $info->name,
            'email' => $info->email,
            'cv_data' => $info->cv_json,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    // Return specific person's CV in XML
    public function xml($id)
    {
        $user = Auth::user();

        if ($user->email !== 'admin@gmail.com') {
            abort(403, 'Unauthorized action.');
        }

        $info = Info::findOrFail($id);

        // Validate XML content
        try {
            new \SimpleXMLElement($info->cv_xml); // Just validate, no need to re-output via XML builder
        } catch (\Exception $e) {
            abort(500, 'Invalid XML in database for user ID: ' . $id);
        }

        return response($info->cv_xml, 200)
            ->header('Content-Type', 'application/xml');
    }

    public function api(Request $request)
    {
        $user = Auth::user();

        // Only admin@gmail.com can access
        if ($user->email !== 'admin@gmail.com') {
            abort(403, 'Unauthorized');
        }

        // Validate required parameters
        $name = $request->query('name');
        $type = $request->query('type');

        if (!$name || !$type) {
            return response()->json([
                'error' => 'Missing required parameters: name and type'
            ], 400);
        }

        // Find user by name
        $info = Info::where('name', $name)->first();

        if (!$info) {
            return response()->json([
                'error' => 'User not found'
            ], 404);
        }

        // Return based on type
        if ($type === 'json') {
            return response()->json([
                'id' => $info->id,
                'name' => $info->name,
                'email' => $info->email,
                'cv_data' => $info->cv_json,
            ], 200, [], JSON_PRETTY_PRINT);
        }

        if ($type === 'xml') {
            // Validate XML
            try {
                new \SimpleXMLElement($info->cv_xml);
            } catch (\Exception $e) {
                abort(500, 'Invalid XML stored for this user.');
            }

            return response($info->cv_xml, 200)
                ->header('Content-Type', 'application/xml');
        }

        return response()->json([
            'error' => 'Invalid type. Use "json" or "xml".'
        ], 400);
}
}