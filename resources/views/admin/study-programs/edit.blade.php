@extends('layouts.admin')

@section('title', 'Edit Program Studi — Admin Sarabakawa')
@section('page_title', 'Edit Program Studi')
@section('page_subtitle', 'Perbarui informasi program studi')

@section('content')
    <section class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl max-w-4xl">
        <form method="POST" action="{{ route('admin.study-programs.update', $studyProgram) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-lg">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-xs">
                <label for="name" class="font-label text-label-sm text-on-surface">Nama Program Studi</label>
                <input id="name" name="name" type="text" value="{{ old('name', $studyProgram->name) }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="degree" class="font-label text-label-sm text-on-surface">Jenjang</label>
                <input id="degree" name="degree" type="text" value="{{ old('degree', $studyProgram->degree) }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="faculty" class="font-label text-label-sm text-on-surface">Fakultas (Opsional)</label>
                <input id="faculty" name="faculty" type="text" value="{{ old('faculty', $studyProgram->faculty) }}" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="accreditation" class="font-label text-label-sm text-on-surface">Akreditasi (Opsional)</label>
                <input id="accreditation" name="accreditation" type="text" value="{{ old('accreditation', $studyProgram->accreditation) }}" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="image" class="font-label text-label-sm text-on-surface">Ganti Gambar (Opsional)</label>
                <input id="image" name="image" type="file" accept="image/*" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-sm">
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="description" class="font-label text-label-sm text-on-surface">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">{{ old('description', $studyProgram->description) }}</textarea>
            </div>

            <div class="md:col-span-2 pt-md border-t border-outline-subtle flex flex-col sm:flex-row justify-end gap-sm">
                <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center px-lg py-sm rounded bg-surface text-deep-navy border border-outline font-label text-label-lg hover:bg-surface-subtle">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center px-xl py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue">Perbarui Program Studi</button>
            </div>
        </form>
    </section>
@endsection
