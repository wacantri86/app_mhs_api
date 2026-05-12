<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;

class MahasiswaController extends Controller
{
    private function jsonResponse(
        int $status,
        string $message,
        mixed $data = null,
        int
        $httpCode = 200
    ) {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ], $httpCode);
    }
    public function index()
    {
        return $this->jsonResponse(1, 'Success', Mahasiswa::all());
    }

    public function store(Request $request)
{
    if ($request->user()->posisi !== 'Admin') {
        return response()->json(['status' => 0, 'message' => 'Hanya admin yang bisa menambah data'], 403);
    }

    try {
            $validated = $request->validate([
                'nim' => 'required|string|max:10',
                'nama' => 'required|string',
                'jurusan' => 'required|string',
                'file' => [
                    'nullable',
                    File::types([
                        'pdf',
                        'doc',
                        'docx',
                        'txt',
                        'jpg',
                        'jpeg',
                        'png',
                        'gif'
                    ])->max(10 * 1024)
                ],
            ]);
            $data = [
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'jurusan' => $validated['jurusan'],
            ];
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $path = $file->store('mahasiswas', 'public');
                $data['file_path'] = $path;
                $data['file_type'] = $file->getMimeType();
            }
            $mhs = Mahasiswa::create($data);
            return $this->jsonResponse(1, 'Mahasiswa created', $mhs, 201);
        } catch (ValidationException $e) {
            return $this->jsonResponse(0, $e->getMessage(), $e->errors(), 422);
        }
}

    public function show($id)
    {
        $mhs = Mahasiswa::find($id);
        if (!$mhs) {
            return $this->jsonResponse(0, 'Mahasiswa not found');
        }
        return $this->jsonResponse(1, 'Success', $mhs);
    }
    public function update(Request $request, $id)
    {
        $mhs = Mahasiswa::find($id);
        if (!$mhs) {
            return $this->jsonResponse(0, 'Mahasiswa not found');
        }
        try {
            $validated = $request->validate([
                'nim' => 'sometimes|string|max:10',
                'nama' => 'sometimes|string',
                'jurusan' => 'sometimes|string',
                'file' => [
                    'nullable',
                    File::types([
                        'pdf',
                        'doc',
                        'docx',
                        'txt',
                        'jpg',
                        'jpeg',
                        'png',
                        'gif'
                    ])->max(10 * 1024)
                ],
            ]);
            $data = [];
            if (array_key_exists('nim', $validated)) {
                $data['nim'] = $validated['nim'];
            }
            if (array_key_exists('nama', $validated)) {
                $data['nama'] = $validated['nama'];
            }
            if (array_key_exists('jurusan', $validated)) {
                $data['jurusan'] = $validated['jurusan'];
            }
            if ($request->hasFile('file')) {
                if ($mhs->file_path && Storage::disk('public')->exists($mhs->file_path)) {
                    Storage::disk('public')->delete($mhs->file_path);
                }
                $file = $request->file('file');
                $path = $file->store('mahasiswas', 'public');
                $data['file_path'] = $path;
                $data['file_type'] = $file->getMimeType();
            }
            $mhs->update($data);
            return $this->jsonResponse(1, 'Mahasiswa updated', $mhs);
        } catch (ValidationException $e) {
            return $this->jsonResponse(0, $e->getMessage(), $e->errors(), 422);
        }
    }
    public function destroy($id)
    {
        $mhs = Mahasiswa::find($id);
        if (!$mhs) {
            return $this->jsonResponse(0, 'Mahasiswa not found');
        }
        if ($mhs->file_path && Storage::disk('public')->exists($mhs->file_path)) {
            Storage::disk('public')->delete($mhs->file_path);
        }
        $mhs->delete();
        return $this->jsonResponse(1, 'Mahasiswa deleted', null);
    }
}