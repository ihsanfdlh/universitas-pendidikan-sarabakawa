@extends('layouts.admin')

@section('title', 'Edit Perangkat Ajar — Admin Sarabakawa')
@section('page_title', 'Edit Perangkat Ajar')
@section('page_subtitle', 'Perbarui informasi dan berkas perangkat ajar')

@section('content')
    <section class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl max-w-4xl">
        <form method="POST" action="{{ route('admin.teaching-materials.update', $teachingMaterial) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-lg">
            @csrf
            @method('PUT')

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="title" class="font-label text-label-sm text-on-surface">Judul Perangkat Ajar</label>
                <input id="title" name="title" type="text" value="{{ old('title', $teachingMaterial->title) }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="study_program_id" class="font-label text-label-sm text-on-surface">Program Studi</label>
                <select id="study_program_id" name="study_program_id" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
                    <option value="">Lintas Program Studi</option>
                    @foreach ($studyPrograms as $prodi)
                        <option value="{{ $prodi->id }}" @selected(old('study_program_id', $teachingMaterial->study_program_id) == $prodi->id)>{{ $prodi->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-xs">
                <label for="category" class="font-label text-label-sm text-on-surface">Kategori</label>
                <select id="category" name="category" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
                    @foreach (['RPS', 'Modul', 'Silabus', 'Bahan Ajar'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $teachingMaterial->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-xs">
                <label for="lecturer_name" class="font-label text-label-sm text-on-surface">Nama Dosen Pengampu</label>
                <input id="lecturer_name" name="lecturer_name" type="text" value="{{ old('lecturer_name', $teachingMaterial->lecturer_name) }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="file" class="font-label text-label-sm text-on-surface">Ganti File Dokumen (Saat ini: {{ $teachingMaterial->file_type }} &bull; {{ $teachingMaterial->file_size }})</label>
                <input id="file" name="file" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-sm">
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="description" class="font-label text-label-sm text-on-surface">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">{{ old('description', $teachingMaterial->description) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="inline-flex items-center gap-sm cursor-pointer">
                    <input name="is_published" type="checkbox" value="1" @checked(old('is_published', $teachingMaterial->is_published)) class="w-4 h-4 rounded-sm border-outline text-deep-navy focus:ring-academic-blue">
                    <span class="font-body text-body-md text-on-surface">Publikasikan di repositori publik</span>
                </label>
            </div>

            <div class="md:col-span-2 pt-md border-t border-outline-subtle flex flex-col sm:flex-row justify-end gap-sm">
                <a href="{{ route('admin.teaching-materials.index') }}" class="inline-flex items-center justify-center px-lg py-sm rounded bg-surface text-deep-navy border border-outline font-label text-label-lg hover:bg-surface-subtle">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center px-xl py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue">Perbarui Perangkat Ajar</button>
            </div>
        </form>
    </section>
@endsection
