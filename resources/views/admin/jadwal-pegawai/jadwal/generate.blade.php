@extends('layouts.app')

@section('title', 'Generate Jadwal Pegawai')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-cogs me-2"></i>Generate Jadwal</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.jadwal.generate') }}" method="POST">
                    @csrf

                    <!-- Pilihan Tipe Generate -->
                    <div class="mb-3">
                        <label for="tipe_generate" class="form-label">Pilih Tipe Generate <span class="text-danger">*</span></label>
                        <select class="form-select @error('tipe_generate') is-invalid @enderror" 
                                id="tipe_generate" 
                                name="tipe_generate" 
                                onchange="toggleSections(this.value)" 
                                required>
                            <option value="">-- Pilih Tipe Generate --</option>
                            <option value="shift" {{ old('tipe_generate') == 'shift' ? 'selected' : '' }}>
                                SHIFT - Generate berdasarkan jabatan
                            </option>
                            <option value="non_shift" {{ old('tipe_generate') == 'non_shift' ? 'selected' : '' }}>
                                NON-SHIFT - Generate berdasarkan pegawai
                            </option>
                        </select>
                        @error('tipe_generate')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- SECTION SHIFT -->
                    <div id="shift-section" style="display: none;">
                        <div class="alert alert-success mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Generate jadwal untuk semua pegawai dalam jabatan yang dipilih
                        </div>

                        <div class="mb-3">
                            <label for="jabatan_id" class="form-label">Pilih Jabatan <span class="text-danger">*</span></label>
                            <select class="form-select @error('jabatan_id') is-invalid @enderror" 
                                    id="jabatan_id" 
                                    name="jabatan_id">
                                <option value="">-- Pilih Jabatan --</option>
                                @foreach($jabatans as $jab)
                                <option value="{{ $jab->id }}" {{ old('jabatan_id') == $jab->id ? 'selected' : '' }}>
                                    {{ $jab->nama_jabatan }}
                                </option>
                                @endforeach
                            </select>
                            @error('jabatan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                                           id="tanggal_mulai" 
                                           name="tanggal_mulai" 
                                           min="{{ now()->format('Y-m-d') }}"
                                           value="{{ old('tanggal_mulai', now()->format('Y-m-d')) }}">
                                    @error('tanggal_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                           id="tanggal_selesai" 
                                           name="tanggal_selesai" 
                                           min="{{ now()->format('Y-m-d') }}"
                                           value="{{ old('tanggal_selesai', now()->addMonth()->format('Y-m-d')) }}">
                                    @error('tanggal_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Jadwal yang sudah ada pada periode ini akan dihapus dan digantikan dengan jadwal baru.
                        </div>
                    </div>

                    <!-- SECTION NON-SHIFT -->
                    <div id="non-shift-section" style="display: none;">
                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Generate jadwal untuk pegawai yang dipilih
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Pegawai Non-Shift <span class="text-danger">*</span></label>
                            
                            <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto; background-color: #f8f9fa;">
                                @if($pegawaiNonShift->isEmpty())
                                    <div class="alert alert-warning mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Tidak ada pegawai non-shift tersedia.
                                    </div>
                                @else
                                    @foreach($pegawaiNonShift->groupBy('jabatan.nama_jabatan') as $namaJabatan => $pegawais)
                                    <div class="mb-3 pb-3 border-bottom">
                                        <h6 class="text-primary mb-2">
                                            <i class="fas fa-briefcase me-1"></i>{{ $namaJabatan }}
                                        </h6>
                                        @foreach($pegawais as $peg)
                                        <div class="form-check mb-2">
                                            <input type="checkbox" 
                                                   class="form-check-input" 
                                                   id="pegawai_{{ $peg->no_id_card }}" 
                                                   name="pegawai_ids[]" 
                                                   value="{{ $peg->no_id_card }}"
                                                   {{ in_array($peg->no_id_card, old('pegawai_ids', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="pegawai_{{ $peg->no_id_card }}">
                                                {{ $peg->nama_pegawai }} <span class="text-muted">({{ $peg->no_id_card }})</span>
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endforeach
                                @endif
                            </div>

                            @error('pegawai_ids')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_mulai_nonshift" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('tanggal_mulai_nonshift') is-invalid @enderror" 
                                           id="tanggal_mulai_nonshift" 
                                           name="tanggal_mulai_nonshift" 
                                           min="{{ now()->format('Y-m-d') }}"
                                           value="{{ old('tanggal_mulai_nonshift', now()->format('Y-m-d')) }}">
                                    @error('tanggal_mulai_nonshift')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_selesai_nonshift" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('tanggal_selesai_nonshift') is-invalid @enderror" 
                                           id="tanggal_selesai_nonshift" 
                                           name="tanggal_selesai_nonshift" 
                                           min="{{ now()->format('Y-m-d') }}"
                                           value="{{ old('tanggal_selesai_nonshift', now()->addMonth()->format('Y-m-d')) }}">
                                    @error('tanggal_selesai_nonshift')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Jadwal yang sudah ada untuk pegawai yang dipilih pada periode ini akan dihapus dan digantikan dengan jadwal baru.
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" 
                                class="btn btn-primary"
                                onclick="return confirm('Apakah Anda yakin ingin generate jadwal?\n\nJadwal yang sudah ada pada periode ini akan DIHAPUS dan DIGANTIKAN dengan jadwal baru.')">
                            <i class="fas fa-cogs me-2"></i>Generate Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleSections(value) {
    const shiftSection = document.getElementById('shift-section');
    const nonShiftSection = document.getElementById('non-shift-section');
    
    if (value === 'shift') {
        shiftSection.style.display = 'block';
        nonShiftSection.style.display = 'none';
    } else if (value === 'non_shift') {
        shiftSection.style.display = 'none';
        nonShiftSection.style.display = 'block';
    } else {
        shiftSection.style.display = 'none';
        nonShiftSection.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const tipeGenerate = document.getElementById('tipe_generate').value;
    if (tipeGenerate) {
        toggleSections(tipeGenerate);
    }
});
</script>
@endsection