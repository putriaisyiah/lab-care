<div class="form-grid">
    <div>
        <label for="id_perangkat">Perangkat</label>
        <select name="id_perangkat" id="id_perangkat" required>
            <option value="">-- Pilih perangkat --</option>
            @foreach($perangkat as $device)
                <option value="{{ $device->id_perangkat }}"
                    @selected(old('id_perangkat', $item->id_perangkat ?? '') == $device->id_perangkat)>
                    {{ $device->kode_inventaris_simulasi }} — {{ $device->jenis_model }}
                </option>
            @endforeach
        </select>
        @error('id_perangkat') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div>
        <label for="id_penanggung_jawab">Teknisi Penanggung Jawab</label>
        <select name="id_penanggung_jawab" id="id_penanggung_jawab" required>
            <option value="">-- Pilih teknisi --</option>
            @foreach($teknisi as $person)
                <option value="{{ $person->id_pengguna }}"
                    @selected(old('id_penanggung_jawab', $item->id_penanggung_jawab ?? '') == $person->id_pengguna)>
                    {{ $person->nama_pengguna }}
                </option>
            @endforeach
        </select>
        @error('id_penanggung_jawab') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div>
        <label for="tanggal_jadwal_simulasi">Tanggal Pemeliharaan</label>
        <input type="date" name="tanggal_jadwal_simulasi" id="tanggal_jadwal_simulasi"
               value="{{ old('tanggal_jadwal_simulasi', $item->tanggal_jadwal_simulasi ?? '') }}" required>
        @error('tanggal_jadwal_simulasi') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div>
        <label for="jenis_kegiatan">Jenis Kegiatan</label>
        <input type="text" name="jenis_kegiatan" id="jenis_kegiatan" maxlength="150"
               placeholder="Contoh: Pembersihan debu CPU dan monitor"
               value="{{ old('jenis_kegiatan', $item->jenis_kegiatan ?? '') }}" required>
        @error('jenis_kegiatan') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div>
        <label for="frekuensi">Frekuensi</label>
        <select name="frekuensi" id="frekuensi">
            <option value="">-- Pilih frekuensi --</option>
            @foreach(['Mingguan','Bulanan','Dua Bulanan','Triwulanan','Semesteran','Tahunan'] as $freq)
                <option value="{{ $freq }}" @selected(old('frekuensi', $item->frekuensi ?? '') == $freq)>{{ $freq }}</option>
            @endforeach
        </select>
        @error('frekuensi') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div>
        <label for="status_jadwal">Status Jadwal</label>
        <select name="status_jadwal" id="status_jadwal" required>
            @foreach(['Terjadwal','Selesai','Ditunda'] as $status)
                <option value="{{ $status }}" @selected(old('status_jadwal', $item->status_jadwal ?? 'Terjadwal') == $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status_jadwal') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="full">
        <label for="catatan">Catatan</label>
        <textarea name="catatan" id="catatan" rows="4" placeholder="Tambahkan catatan pemeliharaan (opsional)">{{ old('catatan', $item->catatan ?? '') }}</textarea>
        @error('catatan') <small class="error">{{ $message }}</small> @enderror
    </div>
</div>
