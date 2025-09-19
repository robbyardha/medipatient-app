<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class PatientController extends Controller
{
    public function getDataAjax(Request $request)
    {

        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $draw = intval($request->input('draw'));

        $page = ($start / $length) + 1;


        $response = Http::withHeaders([
            'X-username' => 'admin',
            'X-password' => 'secret',
        ])->get('https://mockapi.pkuwsb.id/api/patient', [
            'page' => $page,
            'per_page' => $length,
        ]);

        if (!$response->successful()) {
            return response()->json([
                'draw' => $draw,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'Gagal mengambil data pasien'
            ], 500);
        }

        $result = $response->json();

        $data = $result['data']['data'];
        $total = $result['data']['total'];

        $formatted = collect($data)->map(function ($item, $index) use ($start) {

            $statusMarried = $item['married_status'] ?? 'Belum Kawin';
            $color = match ($statusMarried) {
                'Kawin' => 'emerald-500',
                'Cerai Mati' => 'rose-500',
                'Cerai Hidup' => 'orange-500',
                default => 'gray-500',
            };

            return [
                'DT_RowIndex' => $start + $index + 1,
                'rm_number' => $item['rm_number'] ?? '-',
                'full_name' => strtoupper($item['first_name'] . ' ' . $item['last_name']),
                'gender' => strtolower($item['gender']) == 'female' ? 'P' : 'L',
                'ethnic' => $item['ethnic'] ?? '-',
                'education' => $item['education'] ?? '-',
                'job' => $item['job'] ?? '-',
                'married_status' => "<h6><span class='badge color-{$color}'>{$statusMarried}</span></h6>",
                'blood_type' => $item['blood_type'] ?? '-',
                'action' => view('patient.action', ['data' => $item])->render(),
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $formatted,
        ]);
    }




    public function index()
    {
        $data = [
            'title' => 'Patient'
        ];
        return view('patient.index', $data);
    }


    public function create(Request $request)
    {
        if ($request->isMethod("get")) {
            $data = [
                'title' => 'Add New Patient',
            ];
            return view('patient.create', $data);
        }

        if ($request->isMethod("post")) {

            $getResponse = Http::withHeaders([
                'X-username' => 'admin',
                'X-password' => 'secret',
            ])->get('https://mockapi.pkuwsb.id/api/patient', [
                'page' => 1,
                'per_page' => 1000,
            ]);

            if (!$getResponse->successful()) {
                return redirect()->back()->with('error', 'Gagal mengambil data pasien')->withInput();
            }

            $patients = $getResponse->json()['data']['data'];

            $exists = collect($patients)->contains(function ($patient) use ($request) {
                return $patient['rm_number'] === $request->rm_number;
            });

            if ($exists) {
                return redirect()->back()->with('error', 'Nomor RM sudah terdaftar')->withInput();
            }


            $validator = Validator::make($request->all(), [
                'rm_number' => 'required|max:255',
                'first_name' => 'required|max:255',
                'last_name' => 'required|max:255',
                'gender' => 'required|in:male,female',
                'birth_place' => 'nullable|max:255',
                'birth_date' => 'nullable|date',
                'phone_number' => 'nullable|max:255',
                'street_address' => 'nullable|max:255',
                'city_address' => 'nullable|max:255',
                'state_address' => 'nullable|max:255',
                'emergency_full_name' => 'nullable|max:255',
                'emergency_phone_number' => 'nullable|max:255',
                'identity_number' => 'nullable|max:255',
                'bpjs_number' => 'nullable|max:255',
                'ethnic' => 'nullable|max:255',
                'education' => 'nullable|max:255',
                'married_status' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
                'father_name' => 'nullable|max:255',
                'mother_name' => 'nullable|max:255',
                'job' => 'nullable|in:Pelajar,Mahasiswa,Pegawai Negeri,Pegawai Swasta,Wiraswasta,Petani,Nelayan,Buruh,Ibu RumahTangga,Tidak Bekerja,Pensiunan,Lainnya',
                'blood_type' => 'nullable|in:A,B,O,AB',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            try {
                $response = Http::withHeaders([
                    'X-username' => 'admin',
                    'X-password' => 'secret',
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])->post('https://mockapi.pkuwsb.id/api/patient', [
                    'rm_number' => $request->rm_number,
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'gender' => $request->gender,
                    'birth_place' => $request->birth_place ?? null,
                    'birth_date' => $request->birth_date ?? null,
                    'phone_number' => $request->phone_number ?? null,
                    'street_address' => $request->street_address ?? null,
                    'city_address' => $request->city_address ?? null,
                    'state_address' => $request->state_address ?? null,
                    'emergency_full_name' => $request->emergency_full_name ?? null,
                    'emergency_phone_number' => $request->emergency_phone_number ?? null,
                    'identity_number' => $request->identity_number ?? null,
                    'bpjs_number' => $request->bpjs_number ?? null,
                    'ethnic' => $request->ethnic ? json_encode($request->ethnic) : null,
                    'education' => $request->education ?? null,
                    'communication_barrier' => null,
                    'disability_status' => null,
                    'married_status' => $request->married_status,
                    'father_name' => $request->father_name ?? null,
                    'mother_name' => $request->mother_name ?? null,
                    'job' => $request->job ?? null,
                    'blood_type' => $request->blood_type ?? null,
                ]);

                if ($response->successful()) {
                    return redirect('/master/patient')->with('success', 'Data pasien berhasil disimpan.');
                } else {
                    return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $response->body())->withInput();
                }
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
            }
        }
    }

    public function edit($id)
    {

        $response = Http::withHeaders([
            'X-username' => 'admin',
            'X-password' => 'secret',
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->get("https://mockapi.pkuwsb.id/api/patient/{$id}");

        if ($response->successful()) {
            $patientData = $response->json('data');
            $data = [
                'title' => 'Edit Patient ' . ($patientData['first_name'] ?? ''),
                'patient' => $patientData,
            ];
            return view('patient.edit', $data);
        } elseif ($response->status() === 404) {
            return redirect('/master/patient')->with('error', 'Pasien tidak ditemukan.');
        } else {
            return redirect('/master/patient')->with('error', 'Gagal mengambil data pasien dari server.');
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'rm_number' => [
                'required',
                'string',
                Rule::unique('patients', 'rm_number')->ignore($id),
            ],
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'gender' => 'required|in:male,female',
            'birth_place' => 'required|string',
            'birth_date' => 'required|date',
            'phone_number' => 'required|string',
            'street_address' => 'required|string',
            'city_address' => 'required|string',
            'state_address' => 'required|string',
            'emergency_full_name' => 'required|string',
            'emergency_phone_number' => 'required|string',
            'identity_number' => 'required|string',
            'bpjs_number' => 'nullable|string',
            'ethnic' => 'required|string',
            'education' => 'required|string',
            'married_status' => 'required|string',
            'father_name' => 'required|string',
            'mother_name' => 'required|string',
            'job' => 'required|string',
            'blood_type' => 'required|string',
        ]);

        $response = Http::withHeaders([
            'X-username' => 'admin',
            'X-password' => 'secret',
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->put("https://mockapi.pkuwsb.id/api/patient/{$id}", $validated);


        if ($response->successful()) {
            return redirect('/master/patient')->with('success', 'Data Pasien berhasil diperbarui');
        } else {
            return redirect("/master/patient/edit/" . $id)
                ->with('error', 'Terjadi kesalahan saat memperbarui data')
                ->withInput();
        }
    }

    public function delete($id)
    {

        $response = Http::withHeaders([
            'X-username' => 'admin',
            'X-password' => 'secret',
            'Accept' => 'application/json',
        ])->delete("https://mockapi.pkuwsb.id/api/patient/{$id}");

        if ($response->successful()) {
            return response()->json(['success' => true, 'message' => 'Data pasien berhasil dihapus!']);
        } else if ($response->status() == 404) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        } else {
            return response()->json(['success' => false, 'message' => 'gagal hapus data'], $response->status());
        }
    }
}
