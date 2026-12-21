@extends('layouts.admin')

@section('title', 'Tambah Berita & Pengumuman — Admin Sarabakawa')
@section('page_title', 'Tambah Berita & Pengumuman')
@section('page_subtitle', 'Buat artikel berita atau pengumuman resmi baru')

@section('content')
    <section class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl max-w-4xl">
        <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-lg">
            @csrf

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="title" class="font-label text-label-sm text-on-surface">Judul Artikel</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="type" class="font-label text-label-sm text-on-surface">Tipe</label>
                <select id="type" name="type" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
                    <option value="berita" @selected(old('type') === 'berita')>Berita</option>
                    <option value="pengumuman" @selected(old('type') === 'pengumuman')>Pengumuman</option>
                </select>
            </div>

            <div class="flex flex-col gap-xs">
                <label for="thumbnail" class="font-label text-label-sm text-on-surface">Gambar Sampul (Opsional, maks. 2 MB)</label>
                <input id="thumbnail" name="thumbnail" type="file" accept="image/*" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-sm">
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="excerpt" class="font-label text-label-sm text-on-surface">Ringkasan (Excerpt)</label>
                <textarea id="excerpt" name="excerpt" rows="2" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">{{ old('excerpt') }}</textarea>
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="content" class="font-label text-label-sm text-on-surface">Isi Artikel</label>
                <textarea id="content" name="content" rows="7" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">{{ old('content') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="inline-flex items-center gap-sm cursor-pointer">
                    <input name="is_published" type="checkbox" value="1" @checked(old('is_published', true)) class="w-4 h-4 rounded-sm border-outline text-deep-navy focus:ring-academic-blue">
                    <span class="font-body text-body-md text-on-surface">Terbitkan sekarang</span>
                </label>
            </div>

            <div class="md:col-span-2 pt-md border-t border-outline-subtle flex flex-col sm:flex-row justify-end gap-sm">
                <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center justify-center px-lg py-sm rounded bg-surface text-deep-navy border border-outline font-label text-label-lg hover:bg-surface-subtle">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center px-xl py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue">Simpan Artikel</button>
            </div>
        </form>
    </section>
@endsection
