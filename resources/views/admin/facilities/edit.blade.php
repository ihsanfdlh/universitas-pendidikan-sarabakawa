@extends('layouts.admin')

@section('title', 'Edit Fasilitas — Admin Sarabakawa')
@section('page_title', 'Edit Fasilitas Kampus')
@section('page_subtitle', 'Perbarui informasi fasilitas kampus')

@section('content')
    <section class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl max-w-4xl">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-lg">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-xs">
                <label for="name" class="font-label text-label-sm text-on-surface">Nama Fasilitas</label>
                <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="category" class="font-label text-label-sm text-on-surface">Kategori (Opsional)</label>
                <input id="category" name="category" type="text" value="{{ old('category', $facility->category) }}" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="image" class="font-label text-label-sm text-on-surface">Ganti Foto (Opsional)</label>
                <input id="image" name="image" type="file" accept="image/*" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-sm">
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="description" class="font-label text-label-sm text-on-surface">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">{{ old('description', $facility->description) }}</textarea>
            </div>

            <div class="md:col-span-2 pt-md border-t border-outline-subtle flex flex-col sm:flex-row justify-end gap-sm">
                <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center px-lg py-sm rounded bg-surface text-deep-navy border border-outline font-label text-label-lg hover:bg-surface-subtle">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center px-xl py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue">Perbarui Fasilitas</button>
            </div>
        </form>
    </section>
@endsection
