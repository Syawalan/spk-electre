@extends('layouts.app')

@section('content')
    
    <div class="page-container">
        <h2 class="page-title">Daftar Pengguna</h2>

        <div class="content-card shadow-md p-6">
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="header-name">Nama</th>
                        <th class="header-email">Email</th>
                        <th class="header-role">Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td> 
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if ($users->isEmpty())
                <p class="text-muted mt-4">Belum ada pengguna yang terdaftar.</p>
            @endif

        </div>
    </div>
@endsection

{{-- 
Tambahkan CSS berikut ke dalam blok <style> di layouts/app.blade.php 
untuk styling tabel dasar:
--}}
<style>
    /* ... (CSS kustom lainnya) ... */
    
    .page-title {
        font-size: 1.5rem; /* H2 */
        margin-bottom: 1.5rem;
        color: var(--color-text-dark);
        font-weight: 600;
    }
    .content-card {
        background-color: var(--color-white);
        border-radius: 0.5rem; /* Rounded-lg */
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    .data-table th, .data-table td {
        padding: 0.75rem;
        text-align: left;
        border-bottom: 1px solid var(--color-border);
    }
    .data-table th {
        background-color: var(--color-background);
        font-weight: 600;
        color: var(--color-text-dark);
        text-transform: uppercase;
        font-size: 0.875rem;
    }
    .data-table tbody tr:hover {
        background-color: var(--color-background); /* Hover effect */
    }
    .data-table tbody tr:last-child td {
        border-bottom: none;
    }
</style>