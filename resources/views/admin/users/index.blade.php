@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Pengguna</h1>
            <p class="page-subtitle">{{ number_format($users->total(), 0, ',', '.') }} akun admin dan kasir</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah Pengguna</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="num">Transaksi</th>
                        <th class="text-right" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="primary-cell">
                                    {{ $user->name }}
                                    @if ($user->id === auth()->id())
                                        <span class="badge badge-neutral">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td class="mono">{{ $user->username }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'badge-primary' : 'badge-neutral' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="num">{{ number_format($user->transactions_count, 0, ',', '.') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-link">Edit</a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                                              class="inline-form"
                                              onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $user->name }}?')">
                                            @csrf
                                            <button type="submit" class="btn-link {{ $user->is_active ? 'danger' : '' }}">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><div class="empty-state">Belum ada pengguna.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $users])
    </div>
@endsection
