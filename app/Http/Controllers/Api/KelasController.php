<?php

// namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use App\Models\Kelas;

// class KelasController extends Controller
// {
//     // Create
//     public function create(Request $request)
//     {
//         $data = $request->validate([
//             'nama_kelas' => 'required|string',
//             'ruang' => 'nullable|string',
//         ]);

//         $k = Kelas::create($data);
//         return response()->json($k, 201);
//     }

//     // Read (list & single)
//     public function read(Request $request)
//     {
//         if ($request->has('id')) {
//             $k = Kelas::find($request->id);
//             if (!$k) return response()->json(['message' => 'Not Found'], 404);
//             return response()->json($k);
//         }

//         $perPage = $request->get('per_page', 15);
//         $list = Kelas::paginate($perPage);
//         return response()->json($list);
//     }

//     // Update
//     public function update(Request $request)
//     {
//         $request->validate([
//             'id' => 'required|exists:kelas,id',
//             'nama_kelas' => 'sometimes|required|string',
//             'ruang' => 'nullable|string',
//         ]);

//         $k = Kelas::find($request->id);
//         $k->update($request->only(['nama_kelas', 'ruang']));

//         return response()->json($k);
//     }

//     // Delete
//     public function delete(Request $request)
//     {
//         $request->validate(['id' => 'required|exists:kelas,id']);

//         $k = Kelas::find($request->id);
//         $k->delete();

//         return response()->json(['message' => 'Deleted']);
//     }
// }

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas',
            'ruang' => 'nullable|string'
        ]);

        $kelas = Kelas::create($data);
        return response()->json($kelas, 201);
    }

    public function getAll()
    {
        return Kelas::all();
    }

    public function getById($id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return response()->json(['message' => 'Not Found'], 404);
        }
        return $kelas;
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $data = $request->validate([
            'nama_kelas' => 'sometimes|string|unique:kelas,nama_kelas,' . $id,
            'ruang' => 'nullable|string'
        ]);

        $kelas->update($data);
        return $kelas;
    }

    public function delete($id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $kelas->delete();
        return response()->json(['message' => 'Deleted']);
    }
}