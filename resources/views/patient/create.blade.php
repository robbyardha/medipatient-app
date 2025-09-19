@extends('layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span> {{ $title }}</h4>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @elseif(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Basic Bootstrap Table -->
        <div class="card">
            <h5 class="card-header"> {{ $title }}</h5>

            <div class="card-header d-flex justify-content-between align-items-center">
                <a href="/master/patient" class="btn btn-sm color-slate-500 text-white"> <i class='bx bx-arrow-back'></i>
                    Back</a>
            </div>

            <div class="card-body">
                <form method="POST" action="/master/patient/create" enctype="multipart/form-data" id="add-form-client">
                    @csrf

                    <div class="mb-3">
                        <label for="rm_number" class="form-label">{!! requiredFieldLabel('Nomor RM') !!}</label>
                        <input type="text" class="form-control @error('rm_number') is-invalid @enderror" name="rm_number"
                            id="rm_number" value="{{ old('rm_number') }}">
                        @error('rm_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="first_name" class="form-label">{!! requiredFieldLabel('Nama Depan') !!}</label>
                        <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                            name="first_name" id="first_name" value="{{ old('first_name') }}">
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="last_name" class="form-label">{!! requiredFieldLabel('Nama Belakang') !!}</label>
                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name"
                            id="last_name" value="{{ old('last_name') }}">
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="gender" class="form-label">{!! requiredFieldLabel('JK') !!}</label>
                        <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror">
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="birth_place" class="form-label">{!! requiredFieldLabel('Tempat Lahir') !!}</label>
                        <input type="text" class="form-control @error('birth_place') is-invalid @enderror"
                            name="birth_place" id="birth_place" value="{{ old('birth_place') }}">
                        @error('birth_place')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="birth_date" class="form-label">{!! requiredFieldLabel('Tanggal Lahir') !!}</label>
                        <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                            name="birth_date" id="birth_date" value="{{ old('birth_date') }}">
                        @error('birth_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone_number" class="form-label">{!! requiredFieldLabel('Tlp') !!}</label>
                        <input type="text" class="form-control @error('phone_number') is-invalid @enderror"
                            name="phone_number" id="phone_number" value="{{ old('phone_number') }}">
                        @error('phone_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="street_address" class="form-label">{!! requiredFieldLabel('Alamat') !!}</label>
                        <input type="text" class="form-control @error('street_address') is-invalid @enderror"
                            name="street_address" id="street_address" value="{{ old('street_address') }}">
                        @error('street_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="city_address" class="form-label">{!! requiredFieldLabel('Kab/Kota') !!}</label>
                        <input type="text" class="form-control @error('city_address') is-invalid @enderror"
                            name="city_address" id="city_address" value="{{ old('city_address') }}">
                        @error('city_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="state_address" class="form-label">{!! requiredFieldLabel('Prov') !!}</label>
                        <input type="text" class="form-control @error('state_address') is-invalid @enderror"
                            name="state_address" id="state_address" value="{{ old('state_address') }}">
                        @error('state_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="emergency_full_name" class="form-label">{!! requiredFieldLabel('Nama Darurat') !!}</label>
                        <input type="text" class="form-control @error('emergency_full_name') is-invalid @enderror"
                            name="emergency_full_name" id="emergency_full_name"
                            value="{{ old('emergency_full_name') }}">
                        @error('emergency_full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="emergency_phone_number" class="form-label">{!! requiredFieldLabel('Tlp Darurat') !!}</label>
                        <input type="text" class="form-control @error('emergency_phone_number') is-invalid @enderror"
                            name="emergency_phone_number" id="emergency_phone_number"
                            value="{{ old('emergency_phone_number') }}">
                        @error('emergency_phone_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="identity_number" class="form-label">{!! requiredFieldLabel('Nomor Identitas') !!}</label>
                        <input type="text" class="form-control @error('identity_number') is-invalid @enderror"
                            name="identity_number" id="identity_number" value="{{ old('identity_number') }}">
                        @error('identity_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="bpjs_number" class="form-label">{!! requiredFieldLabel('Nomor BPJS') !!}</label>
                        <input type="text" class="form-control @error('bpjs_number') is-invalid @enderror"
                            name="bpjs_number" id="bpjs_number" value="{{ old('bpjs_number') }}">
                        @error('bpjs_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ethnic" class="form-label">{!! requiredFieldLabel('Etnis') !!}</label>
                        <select name="ethnic" id="ethnic"
                            class="form-control @error('ethnic') is-invalid @enderror">
                            <option value="Jawa" {{ old('ethnic') == 'Jawa' ? 'selected' : '' }}>Jawa</option>
                            <option value="Sunda" {{ old('ethnic') == 'Sunda' ? 'selected' : '' }}>Sunda</option>
                            <option value="Batak" {{ old('ethnic') == 'Batak' ? 'selected' : '' }}>Batak</option>
                            <option value="Minang" {{ old('ethnic') == 'Minang' ? 'selected' : '' }}>Minang</option>
                            <option value="Bugis" {{ old('ethnic') == 'Bugis' ? 'selected' : '' }}>Bugis</option>
                            <option value="Papua" {{ old('ethnic') == 'Papua' ? 'selected' : '' }}>Papua</option>
                            <option value="Lainnya" {{ old('ethnic') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>

                        @error('ethnic')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="education" class="form-label">{!! requiredFieldLabel('Pendidikan') !!}</label>
                        <select name="education" id="education"
                            class="form-control @error('education') is-invalid @enderror">
                            <option value="SD" {{ old('education') == 'SD' ? 'selected' : '' }}>SD</option>
                            <option value="SMP" {{ old('education') == 'SMP' ? 'selected' : '' }}>SMP</option>
                            <option value="SMA" {{ old('education') == 'SMA' ? 'selected' : '' }}>SMA</option>
                            <option value="D1" {{ old('education') == 'D1' ? 'selected' : '' }}>D1</option>
                            <option value="D2" {{ old('education') == 'D2' ? 'selected' : '' }}>D2</option>
                            <option value="D3" {{ old('education') == 'D3' ? 'selected' : '' }}>D3</option>
                            <option value="D4" {{ old('education') == 'D4' ? 'selected' : '' }}>D4</option>
                            <option value="S1" {{ old('education') == 'S1' ? 'selected' : '' }}>S1</option>
                            <option value="S2" {{ old('education') == 'S2' ? 'selected' : '' }}>S2</option>
                            <option value="S3" {{ old('education') == 'S3' ? 'selected' : '' }}>S3</option>
                            <option value="Pendidikan Profesi"
                                {{ old('education') == 'Pendidikan Profesi' ? 'selected' : '' }}>Pendidikan Profesi
                            </option>
                        </select>

                        @error('education')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-3">
                        <label for="married_status" class="form-label">{!! requiredFieldLabel('Status Perkawinan') !!}</label>
                        <select name="married_status" id="married_status"
                            class="form-control @error('married_status') is-invalid @enderror">
                            <option value="Belum Kawin" {{ old('married_status') == 'Belum Kawin' ? 'selected' : '' }}>
                                Belum Kawin</option>
                            <option value="Kawin" {{ old('married_status') == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                            <option value="Cerai Hidup" {{ old('married_status') == 'Cerai Hidup' ? 'selected' : '' }}>
                                Cerai Hidup</option>
                            <option value="Cerai Mati" {{ old('married_status') == 'Cerai Mati' ? 'selected' : '' }}>Cerai
                                Mati</option>
                        </select>
                        @error('married_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="father_name" class="form-label">{!! requiredFieldLabel('Nama Ayah') !!}</label>
                        <input type="text" class="form-control @error('father_name') is-invalid @enderror"
                            name="father_name" id="father_name" value="{{ old('father_name') }}">
                        @error('father_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="mother_name" class="form-label">{!! requiredFieldLabel('Nama Ibu') !!}</label>
                        <input type="text" class="form-control @error('mother_name') is-invalid @enderror"
                            name="mother_name" id="mother_name" value="{{ old('mother_name') }}">
                        @error('mother_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="job" class="form-label">{!! requiredFieldLabel('Pekerjaan') !!}</label>
                        <select name="job" id="job" class="form-control @error('job') is-invalid @enderror">
                            <option value="">Pilih Pekerjaan</option>
                            <option value="Pelajar" {{ old('job') == 'Pelajar' ? 'selected' : '' }}>Pelajar</option>
                            <option value="Mahasiswa" {{ old('job') == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            <option value="Pegawai Negeri" {{ old('job') == 'Pegawai Negeri' ? 'selected' : '' }}>Pegawai
                                Negeri</option>
                            <option value="Pegawai Swasta" {{ old('job') == 'Pegawai Swasta' ? 'selected' : '' }}>Pegawai
                                Swasta</option>
                            <option value="Wiraswasta" {{ old('job') == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta
                            </option>
                            <option value="Petani" {{ old('job') == 'Petani' ? 'selected' : '' }}>Petani</option>
                            <option value="Nelayan" {{ old('job') == 'Nelayan' ? 'selected' : '' }}>Nelayan</option>
                            <option value="Buruh" {{ old('job') == 'Buruh' ? 'selected' : '' }}>Buruh</option>
                            <option value="Ibu RumahTangga" {{ old('job') == 'Ibu RumahTangga' ? 'selected' : '' }}>Ibu
                                Rumah Tangga</option>
                            <option value="Tidak Bekerja" {{ old('job') == 'Tidak Bekerja' ? 'selected' : '' }}>Tidak
                                Bekerja</option>
                            <option value="Pensiunan" {{ old('job') == 'Pensiunan' ? 'selected' : '' }}>Pensiunan</option>
                            <option value="Lainnya" {{ old('job') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('job')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-3">
                        <label for="blood_type" class="form-label">{!! requiredFieldLabel('Gol Darah') !!}</label>
                        <select name="blood_type" id="blood_type"
                            class="form-control @error('blood_type') is-invalid @enderror">
                            <option value="A" {{ old('blood_type') == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('blood_type') == 'B' ? 'selected' : '' }}>B</option>
                            <option value="O" {{ old('blood_type') == 'O' ? 'selected' : '' }}>O</option>
                            <option value="AB" {{ old('blood_type') == 'AB' ? 'selected' : '' }}>AB</option>
                        </select>
                        @error('blood_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>

        </div>
        <!--/ Basic Bootstrap Table -->
    </div>
    <!-- / Content -->


    <script>
        document.getElementById('title').addEventListener('input', function(e) {
            let title = e.target.value;

            let slug = title
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-+/, '')
                .replace(/-+$/, '');

            document.getElementById('slug').value = slug;
        });
    </script>
@endsection
