<?php
// namespace App\Http\Controllers\Api;
// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use App\Models\Siswa;

// class SiswaController extends Controller
// {
//     // Create
//     public function create(Request $request)
//     {
//         $data = $request->validate([
//             'nim'=>'required|unique:siswa,nim',
//             'nama'=>'required|string',
//             'email'=>'nullable|email',
//             'kelas_id'=>'nullable|exists:kelas,id',
//         ]);
//         $s = Siswa::create($data);
//         return response()->json($s,201);
//     }

//     // Read (list & single)
//     public function read(Request $request)
//     {
//         // opsi: jika id param -> detail
//         if ($request->has('id')) {
//             $s = Siswa::with('kelas')->find($request->id);
//             if (!$s) return response()->json(['message'=>'Not Found'],404);
//             return response()->json($s);
//         }
//         // list all (paginated)
//         $perPage = $request->get('per_page', 15);
//         $list = Siswa::with('kelas')->paginate($perPage);
//         return response()->json($list);
//     }

//     // Update
//     public function update(Request $request)
//     {
//         $request->validate([
//             'id'=>'required|exists:siswa,id',
//             'nim'=>'sometimes|required|unique:siswa,nim,'.$request->id,
//             'nama'=>'sometimes|required|string',
//             'email'=>'nullable|email',
//             'kelas_id'=>'nullable|exists:kelas,id',
//         ]);
//         $s = Siswa::find($request->id);
//         $s->update($request->only(['nim','nama','email','kelas_id']));
//         return response()->json($s);
//     }

//     // Delete
//     public function delete(Request $request)
//     {
//         $request->validate(['id'=>'required|exists:siswa,id']);
//         $s = Siswa::find($request->id);
//         $s->delete();
//         return response()->json(['message'=>'Deleted']);
//     }
// }
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|unique:siswa,nim',
            'nama' => 'required',
            'email' => 'nullable|email',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $siswa = Siswa::create($data);
        return response()->json($siswa, 201);
    }

    public function getAll()
    {
        return Siswa::with('kelas')->get();
    }

    public function getById($id)
    {
        $siswa = Siswa::with('kelas')->find($id);
        if (!$siswa) {
            return response()->json(['message' => 'Not Found'], 404);
        }
        return $siswa;
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);
        if (!$siswa) return response()->json(['message' => 'Not Found'], 404);

        $data = $request->validate([
            'nim' => 'sometimes|required|unique:siswa,nim,' . $id,
            'nama' => 'sometimes|required',
            'email' => 'nullable|email',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $siswa->update($data);
        return $siswa;
    }

    public function delete($id)
    {
        $siswa = Siswa::find($id);
        if (!$siswa) return response()->json(['message' => 'Not Found'], 404);

        $siswa->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
