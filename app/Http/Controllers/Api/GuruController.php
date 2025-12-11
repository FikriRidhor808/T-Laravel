<?php

// namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use App\Models\Guru;

// class GuruController extends Controller
// {
//     // Create
//     public function create(Request $request)
//     {
//         $data = $request->validate([
//             'nip' => 'required|unique:guru,nip',
//             'nama' => 'required|string',
//             'mata_pelajaran' => 'nullable|string',
//         ]);

//         $g = Guru::create($data);
//         return response()->json($g, 201);
//     }

//     // Read (list & single)
//     public function read(Request $request)
//     {
//         if ($request->has('id')) {
//             $g = Guru::find($request->id);
//             if (!$g) return response()->json(['message' => 'Not Found'], 404);
//             return response()->json($g);
//         }

//         $perPage = $request->get('per_page', 15);
//         $list = Guru::paginate($perPage);
//         return response()->json($list);
//     }

//     // Update
//     public function update(Request $request)
//     {
//         $request->validate([
//             'id' => 'required|exists:guru,id',
//             'nip' => 'sometimes|required|unique:guru,nip,' . $request->id,
//             'nama' => 'sometimes|required|string',
//             'mata_pelajaran' => 'nullable|string',
//         ]);

//         $g = Guru::find($request->id);
//         $g->update($request->only(['nip', 'nama', 'mata_pelajaran']));

//         return response()->json($g);
//     }

//     // Delete
//     public function delete(Request $request)
//     {
//         $request->validate(['id' => 'required|exists:guru,id']);

//         $g = Guru::find($request->id);
//         $g->delete();

//         return response()->json(['message' => 'Deleted']);
//     }
// }
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'nip' => 'required|unique:guru,nip',
            'nama' => 'required',
            'mata_pelajaran' => 'nullable|string'
        ]);

        $guru = Guru::create($data);
        return response()->json($guru, 201);
    }

    public function getAll()
    {
        return Guru::all();
    }

    public function getById($id)
    {
        $guru = Guru::find($id);
        if (!$guru) {
            return response()->json(['message' => 'Not Found'], 404);
        }
        return $guru;
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);
        if (!$guru) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $data = $request->validate([
            'nip' => 'sometimes|required|unique:guru,nip,' . $id,
            'nama' => 'sometimes|required',
            'mata_pelajaran' => 'nullable|string'
        ]);

        $guru->update($data);
        return $guru;
    }

    public function delete($id)
    {
        $guru = Guru::find($id);
        if (!$guru) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $guru->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
