<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Http\Requests\Api\StoreNoteRequest;
use App\Http\Requests\Api\UpdateNoteRequest;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Listar notas activas o eliminadas lógicamente mediante query string.
     * GET /api/notes o /api/notes?trash=true
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // VALOR TÉCNICO: Si mandan ?trash=true, aislamos la papelera
        if ($request->query('trash') === 'true') {
            $notes = $user->notes()->onlyTrashed()->latest()->get();
            return response()->json($notes, 200);
        }

        // De lo contrario, retorna las notas normales activas
        $notes = $user->notes()->latest()->get();
        return response()->json($notes, 200);
    }

    public function store(StoreNoteRequest $request)
    {
        $note = $request->user()->notes()->create($request->validated());
        return response()->json($note, 201);
    }

    public function show(Note $note)
    {
        if ($note->user_id !== auth()->id()) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        return response()->json($note, 200);
    }

    public function update(UpdateNoteRequest $request, Note $note)
    {
        $note->update($request->validated());
        return response()->json($note, 200);
    }

    /**
     * Mover a la papelera (Soft Delete)
     */
    public function destroy(Note $note)
    {
        if ($note->user_id !== auth()->id()) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $note->delete();
        return response()->json(['message' => 'Nota movida a la papelera'], 200);
    }

    /**
     * Alternar el estado de prioridad (Destacar nota)
     * PATCH /api/notes/{id}/toggle-priority
     */
    public function togglePriority(Note $note)
    {
        if ($note->user_id !== auth()->id()) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $note->update(['is_priority' => !$note->is_priority]);
        return response()->json($note, 200);
    }

    /**
     * Restaurar una nota de la papelera
     * POST /api/notes/{id}/restore
     */
    public function restore($id)
    {
        // Al usar Soft Deletes, los modelos normales no se inyectan automáticamente en la ruta si están borrados.
        // Por ende, lo buscamos manualmente con trashed()
        $note = Note::withTrashed()->where('id', $id)->firstOrFail();

        if ($note->user_id !== auth()->id()) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $note->restore();
        return response()->json(['message' => 'Nota restaurada con éxito', 'note' => $note], 200);
    }

    /**
     * Fuerza el borrado permanente físico de la Base de Datos (Hard Delete definitivo)
     * DELETE /api/notes/{id}/force-delete
     */
    public function forceDelete($id)
    {
        $note = Note::withTrashed()->where('id', $id)->firstOrFail();

        if ($note->user_id !== auth()->id()) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $note->forceDelete(); // Destrucción total del registro
        return response()->json(['message' => 'Nota eliminada permanentemente de los discos'], 200);
    }
}