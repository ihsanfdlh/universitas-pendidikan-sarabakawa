@extends('layouts.admin')

@section('title', 'Edit User — Admin Sarabakawa')
@section('page_title', 'Edit User')
@section('page_subtitle', 'Perbarui data dan hak akses user')

@section('content')
    <section class="bg-surface rounded-lg border border-outline-subtle shadow-sm p-lg md:p-xl max-w-3xl">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="grid grid-cols-1 md:grid-cols-2 gap-lg">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-xs">
                <label for="name" class="font-label text-label-sm text-on-surface">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="email" class="font-label text-label-sm text-on-surface">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="flex flex-col gap-xs">
                <label for="role" class="font-label text-label-sm text-on-surface">Role</label>
                <select id="role" name="role" required class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                </select>
            </div>

            <div class="flex flex-col gap-xs">
                <label for="password" class="font-label text-label-sm text-on-surface">Password Baru (Opsional)</label>
                <input id="password" name="password" type="password" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="md:col-span-2 flex flex-col gap-xs">
                <label for="password_confirmation" class="font-label text-label-sm text-on-surface">Konfirmasi Password Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="w-full px-md py-sm rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-academic-blue">
            </div>

            <div class="md:col-span-2 pt-md border-t border-outline-subtle flex flex-col sm:flex-row justify-end gap-sm">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-lg py-sm rounded bg-surface text-deep-navy border border-outline font-label text-label-lg hover:bg-surface-subtle">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center px-xl py-sm rounded bg-deep-navy text-on-deep-navy font-label text-label-lg hover:bg-academic-blue">Perbarui User</button>
            </div>
        </form>
    </section>
@endsection
