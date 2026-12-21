@extends('layouts.admin')

@section('title', 'Tambah Program Studi — Admin Sarabakawa')
@section('page_title', 'Tambah Program Studi')
@section('page_subtitle', 'Tambahkan program studi baru ke portal universitas')

@section('content')
    <section class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl max-w-4xl">
        <form method="POST" action="{{ route('admin.study-programs.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-lg">
            @csrf

            <div class="flex flex-col gap-xs">
                <label for="name" class="font-label text-label-sm text-on-surface">Nama Program Studi</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="degree" class="font-label text-label-sm text-on-surface">Jenjang (mis. S1, S2, PPG)</label>
                <input id="degree" name="degree" type="text" value="{{ old('degree', 'S1') }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="faculty" class="font-label text-label-sm text-on-surface">Fakultas (Opsional)</label>
                <input id="faculty" name="faculty" type="text" value="{{ old('faculty') }}" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="accreditation" class="font-label text-label-sm text-on-surface">Akreditasi (Opsional)</label>
                <input id="accreditation" name="accreditation" type="text" value="{{ old('accreditation') }}" placeholder="Akreditasi Unggul" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="image" class="font-label text-label-sm text-on-surface">Gambar Program Studi (Opsional, maks. 2 MB)</label>
                <input id="image" name="image" type="file" accept="image/*" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-sm">
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="description" class="font-label text-label-sm text-on-surface">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">{{ old('description') }}</textarea>
            </div>

            <div class="md:col-span-2 pt-md border-t border-outline-subtle flex flex-col sm:flex-row justify-end gap-sm">
                <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center px-lg py-sm rounded bg-surface text-deep-navy border border-outline font-label text-label-lg hover:bg-surface-subtle">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center px-xl py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue">Simpan Program Studi</button>
            </div>
        </form>
    </section>
@endsection
