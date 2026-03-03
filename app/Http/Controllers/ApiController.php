<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function status()
    {
        return response()->json([
            'status' => 'OK',
            'message' => 'API is working',
            'version' => '1.0.0',
        ], 200);
    }

    public function clients()
    {
        $clients = Client::paginate(10);
        return response()->json([
            'status' => 'OK',
            'message' => 'Clients retrieved successfully',
            'data' => $clients,
        ], 200);
    }

    public function client(Request $request)
    {
        if (!$request->id) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Client ID is required',
            ], 400);
        }

        $client = Client::find($request->id);
        return response()->json([
            'status' => 'OK',
            'message' => 'Client retrieved successfully',
            'data' => $client,
        ], 200);
    }

    public function addClient(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:clients',
        ]);

        $client = new Client();
        $client->name = $request->name;
        $client->email = $request->email;
        $client->save();

        return response()->json([
            'status' => 'OK',
            'message' => 'Client added successfully',
            'data' => $client,
        ], 200);
    }

    public function updateClient(Request $request)
    {
        if (!$request->id) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Client ID is required',
            ], 400);
        }

        $client = Client::find($request->id);
        if (!$client) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Client not found',
            ], 404);
        }

        $client->name = $request->name ?? $client->name;
        $client->email = $request->email ?? $client->email;
        $client->save();

        return response()->json([
            'status' => 'OK',
            'message' => 'Client updated successfully',
            'data' => $client,
        ], 200);
    }

    public function deleteClient(Request $request)
    {
        if (!$request->id) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Client ID is required',
            ], 400);
        }

        $client = Client::find($request->id);
        if (!$client) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Client not found',
            ], 404);
        }

        $client->delete();

        return response()->json([
            'status' => 'OK',
            'message' => 'Client deleted successfully',
        ], 200);
    }
}
