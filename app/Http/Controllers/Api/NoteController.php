<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $notes = Note::all();
            return NoteResource::collection($notes);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to retrieve notes',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoteRequest $request)
    {
        try {
            $note = Note::create($request->validated());
            return new NoteResource($note);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to create note',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        try {
            return new NoteResource($note);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to retrieve note',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNoteRequest $request, Note $note)
    {
        try {
            $note->update($request->validated());
            return new NoteResource($note);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to update note',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        try {
            $note->delete();
            return response()->json([
                'message' => 'Note deleted successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to delete note',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
